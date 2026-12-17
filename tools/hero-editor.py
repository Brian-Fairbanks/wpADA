"""Open a local browser editor for the WordPress hero slideshow."""

import argparse
import json
import re
import tempfile
import threading
import webbrowser
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer
from pathlib import Path
from urllib.parse import unquote, urlsplit


ROOT = Path(__file__).resolve().parents[1]
HEROES = ROOT / "assets/images/heroes"
CONFIG = HEROES / "slides.json"
IMAGE_TYPES = {".jpg": "image/jpeg", ".jpeg": "image/jpeg", ".png": "image/png", ".webp": "image/webp"}
PAGES = {
    "/": (ROOT / "tools/hero-editor.html", "text/html; charset=utf-8"),
    "/style.css": (ROOT / "style.css", "text/css; charset=utf-8"),
    "/hero-framing.js": (ROOT / "assets/js/hero-framing.js", "text/javascript; charset=utf-8"),
    "/favicon.ico": (ROOT / "assets/images/department-and-iso.webp", "image/webp"),
}
SAVE_LOCK = threading.Lock()


def is_still(path):
    extension = path.suffix.lower()
    if extension in {".jpg", ".jpeg"}:
        return True
    try:
        with path.open("rb") as image:
            if extension == ".webp":
                header = image.read(21)
                return (
                    len(header) == 21 and header[:4] == b"RIFF" and header[8:12] == b"WEBP"
                    and (header[12:16] != b"VP8X" or not (header[20] & 2))
                )
            if image.read(8) != b"\x89PNG\r\n\x1a\n":
                return False
            while len(header := image.read(8)) == 8:
                if header[4:] in {b"acTL", b"IDAT"}:
                    return header[4:] == b"IDAT"
                image.seek(int.from_bytes(header[:4], "big") + 4, 1)
    except OSError:
        return False
    return False


def photos():
    def sort_key(name):
        return [int(part) if part.isdigit() else part.lower() for part in re.split(r"([0-9]+)", name)]

    return sorted(
        (
            path.name for path in HEROES.iterdir()
            if path.is_file() and not path.is_symlink() and not path.name.startswith(".")
            and path.suffix.lower() in IMAGE_TYPES and not path.stem.lower().endswith(".poster") and is_still(path)
        ),
        key=sort_key,
    )


def read_config():
    config = json.loads(CONFIG.read_text(encoding="utf-8-sig")) if CONFIG.exists() else {}
    if not isinstance(config, dict):
        raise ValueError("slides.json must contain a JSON object.")
    return config


def save_photo(name, settings):
    with SAVE_LOCK:
        config = read_config()
        previous = config.get(name)
        config[name] = {**previous, **settings} if isinstance(previous, dict) else settings
        with tempfile.NamedTemporaryFile(
            mode="w", encoding="utf-8", dir=HEROES, suffix=".tmp", delete=False
        ) as output:
            temp_path = Path(output.name)
            try:
                json.dump(config, output, indent=2, ensure_ascii=False, allow_nan=False)
                output.write("\n")
                output.close()
                temp_path.replace(CONFIG)
            finally:
                temp_path.unlink(missing_ok=True)


class EditorHandler(BaseHTTPRequestHandler):
    def send_bytes(self, content, content_type, status=200):
        self.send_response(status)
        self.send_header("Content-Type", content_type)
        self.send_header("Content-Length", str(len(content)))
        self.send_header("Cache-Control", "no-store")
        self.send_header("X-Content-Type-Options", "nosniff")
        self.end_headers()
        self.wfile.write(content)

    def send_json(self, data, status=200):
        self.send_bytes(json.dumps(data).encode("utf-8"), "application/json", status)

    def local_host(self):
        host = f"127.0.0.1:{self.server.server_port}"
        return self.headers.get("Host") == host

    def do_GET(self):
        if not self.local_host():
            self.send_error(403)
            return
        path = urlsplit(self.path).path
        try:
            if path == "/api/slides":
                self.send_json({"photos": photos(), "settings": read_config()})
                return
            if path in PAGES:
                source, content_type = PAGES[path]
            elif path.startswith("/photos/") and (name := unquote(path[8:])) in photos():
                source = HEROES / name
                content_type = IMAGE_TYPES[source.suffix.lower()]
            else:
                self.send_error(404)
                return
            self.send_bytes(source.read_bytes(), content_type)
        except (OSError, ValueError) as error:
            self.send_json({"error": str(error)}, 500)

    def do_POST(self):
        if not self.local_host() or self.headers.get("Origin") != f"http://{self.headers.get('Host')}":
            self.send_error(403)
            return
        if self.path != "/api/slides" or self.headers.get_content_type() != "application/json":
            self.send_error(404)
            return
        try:
            length = int(self.headers.get("Content-Length", "0"))
            if not 0 < length <= 8192:
                raise ValueError("Invalid settings size.")
            data = json.loads(self.rfile.read(length))
            name, settings = data["name"], data["settings"]
            if name not in photos() or not isinstance(settings, dict):
                raise ValueError("Choose a photo from the slideshow folder.")
            save_photo(name, settings)
        except (KeyError, TypeError, OSError, ValueError) as error:
            self.send_json({"error": str(error)}, 400)
            return
        self.send_json({"saved": name})


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--port", type=int, default=0, help="Local port. Defaults to an available port.")
    parser.add_argument("--no-browser", action="store_true", help="Print the editor URL without opening it.")
    args = parser.parse_args()
    with ThreadingHTTPServer(("127.0.0.1", args.port), EditorHandler) as server:
        url = f"http://127.0.0.1:{server.server_port}/"
        print(f"Hero editor at {url}  (Ctrl+C to stop)", flush=True)
        if not args.no_browser:
            threading.Thread(target=webbrowser.open, args=(url,), daemon=True).start()
        try:
            server.serve_forever()
        except KeyboardInterrupt:
            pass
