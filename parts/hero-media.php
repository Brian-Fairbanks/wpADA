<?php
/** Homepage slideshow inventory and media delivery. */

defined( 'ABSPATH' ) || exit;

/** Reject embedded animation so the slideshow can pause all motion. */
function wpada_hero_is_still( $path, $extension ) {
    $stream = @fopen( $path, 'rb' );
    if ( ! $stream ) {
        return false;
    }

    $still = false;
    if ( 'webp' === $extension ) {
        $header = fread( $stream, 21 );
        $still = 21 === strlen( $header ) && 'RIFF' === substr( $header, 0, 4 ) && 'WEBP' === substr( $header, 8, 4 )
            && ( 'VP8X' !== substr( $header, 12, 4 ) || 0 === ( ord( $header[20] ) & 0x02 ) );
    } elseif ( "\x89PNG\r\n\x1a\n" === fread( $stream, 8 ) ) {
        // An animated PNG declares acTL before its first IDAT chunk.
        while ( 8 === strlen( $header = fread( $stream, 8 ) ) ) {
            $chunk = unpack( 'Nlength/a4type', $header );
            if ( 'acTL' === $chunk['type'] || 'IDAT' === $chunk['type'] ) {
                $still = 'IDAT' === $chunk['type'];
                break;
            }
            if ( 0 !== fseek( $stream, $chunk['length'] + 4, SEEK_CUR ) ) {
                break;
            }
        }
    }

    fclose( $stream );
    return $still;
}

function wpada_hero_files() {
    static $files = null;
    if ( null !== $files ) {
        return $files;
    }

    $files = array();
    $directory = get_theme_file_path( 'assets/images/heroes' );
    if ( ! is_dir( $directory ) || ! is_readable( $directory ) ) {
        return $files;
    }

    $types = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'mp4'  => 'video/mp4',
    );

    foreach ( scandir( $directory ) ?: array() as $name ) {
        $extension = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
        $path = $directory . '/' . $name;
        if ( '.' === $name[0] || ! isset( $types[ $extension ] ) || is_link( $path ) || ! is_file( $path ) || ! is_readable( $path ) ) {
            continue;
        }

        if ( in_array( $extension, array( 'png', 'webp' ), true ) && ! wpada_hero_is_still( $path, $extension ) ) {
            continue;
        }

        $files[ $name ] = array( 'path' => $path, 'type' => $types[ $extension ] );
    }

    uksort( $files, 'strnatcasecmp' );
    return $files;
}

function wpada_hero_media_url( $name, $path ) {
    return add_query_arg(
        array( 'wpada_hero_media' => rawurlencode( $name ), 'v' => filemtime( $path ) ),
        home_url( '/' )
    );
}

function wpada_hero_frames( $settings ) {
    $frames = array();
    foreach ( array( 'start', 'end' ) as $key ) {
        $point = $settings[ $key ] ?? null;
        if ( ! is_array( $point ) || ! is_numeric( $point['x'] ?? null ) || ! is_numeric( $point['y'] ?? null ) || ! is_numeric( $point['zoom'] ?? null ) ) {
            continue;
        }
        $frames[ $key ] = array(
            'x'    => max( 0, min( 100, (float) $point['x'] ) ),
            'y'    => max( 0, min( 100, (float) $point['y'] ) ),
            'zoom' => max( 1, min( 2, (float) $point['zoom'] ) ),
        );
    }
    return isset( $frames['start'] ) ? $frames : array();
}

function wpada_hero_slides() {
    $files = wpada_hero_files();
    $config_path = get_theme_file_path( 'assets/images/heroes/slides.json' );
    $config = is_readable( $config_path ) ? json_decode( (string) file_get_contents( $config_path ), true ) : array();
    $slides = array();
    $posters = array();

    foreach ( $files as $name => $file ) {
        if ( 'video/mp4' !== $file['type'] && preg_match( '/\A(.+)\.poster\.[^.]+\z/i', $name, $match ) ) {
            $posters[ $match[1] ] = wpada_hero_media_url( $name, $file['path'] );
        }
    }

    foreach ( $files as $name => $file ) {
        $video = 'video/mp4' === $file['type'];
        $stem = pathinfo( $name, PATHINFO_FILENAME );
        if ( ! $video && '.poster' === strtolower( substr( $stem, -7 ) ) ) {
            continue;
        }

        $settings = $config[ $name ] ?? array();
        $duration = $settings['duration'] ?? null;
        $motion = $settings['motion'] ?? 'none';
        $framing = $video ? array() : wpada_hero_frames( $settings['framing'] ?? array() );
        if ( $framing ) {
            $mobile = wpada_hero_frames( $settings['framing']['mobile'] ?? array() );
            if ( $mobile ) {
                $framing['mobile'] = $mobile;
            }
            $moves = ( isset( $framing['end'] ) && $framing['start'] !== $framing['end'] )
                || ( isset( $mobile['end'] ) && $mobile['start'] !== $mobile['end'] );
            $motion = $moves ? 'framed' : 'none';
        } elseif ( $video || ! in_array( $motion, array( 'zoom', 'pan-left', 'pan-right' ), true ) ) {
            $motion = 'none';
        }
        $slide = array(
            'src'      => wpada_hero_media_url( $name, $file['path'] ),
            'type'     => $video ? 'video' : 'image',
            'duration' => is_numeric( $duration ) ? max( 1, min( 60, (float) $duration ) ) : ( $video ? null : 7 ),
            'motion'   => $motion,
            'poster'   => $video ? ( $posters[ $stem ] ?? '' ) : '',
        );
        if ( $framing ) {
            $slide['framing'] = $framing;
        }
        $slides[] = $slide;
    }

    return $slides;
}

/** Serve only files from the slideshow inventory, including byte ranges for MP4 playback. */
function wpada_serve_hero_media() {
    if ( ! isset( $_GET['wpada_hero_media'] ) ) {
        return;
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ( 'GET' !== $method && 'HEAD' !== $method ) {
        status_header( 405 );
        header( 'Allow: GET, HEAD' );
        exit;
    }

    $name = is_string( $_GET['wpada_hero_media'] ) ? wp_unslash( $_GET['wpada_hero_media'] ) : '';
    $file = wpada_hero_files()[ $name ] ?? null;
    $stream = $file ? @fopen( $file['path'], 'rb' ) : false;
    $stat = $stream ? fstat( $stream ) : array();
    $size = $stat['size'] ?? 0;
    if ( ! $size ) {
        status_header( 404 );
        exit;
    }

    $start = 0;
    $end = $size - 1;
    $range = $_SERVER['HTTP_RANGE'] ?? '';
    header( 'Accept-Ranges: bytes' );
    if ( empty( $_SERVER['HTTP_IF_RANGE'] ) && preg_match( '/\Abytes=(\d*)-(\d*)\z/', $range, $match ) && ( '' !== $match[1] || '' !== $match[2] ) ) {
        if ( '' === $match[1] ) {
            $start = max( 0, $size - (int) $match[2] );
        } else {
            $start = (int) $match[1];
            $end = '' === $match[2] ? $end : min( $end, (int) $match[2] );
        }

        if ( $start > $end ) {
            status_header( 416 );
            header( "Content-Range: bytes */$size" );
            fclose( $stream );
            exit;
        }

        status_header( 206 );
        header( "Content-Range: bytes $start-$end/$size" );
    }

    $remaining = $end - $start + 1;
    header( 'Content-Type: ' . $file['type'] );
    header( 'X-Content-Type-Options: nosniff' );
    header( 'Cache-Control: public, max-age=3600' );
    header( 'Content-Length: ' . $remaining );

    if ( 'GET' === $method ) {
        fseek( $stream, $start );
        while ( $remaining > 0 && ! feof( $stream ) ) {
            $chunk = fread( $stream, min( $remaining, 65536 ) );
            if ( false === $chunk || '' === $chunk ) {
                break;
            }
            echo $chunk;
            $remaining -= strlen( $chunk );
        }
    }

    fclose( $stream );
    exit;
}
add_action( 'template_redirect', 'wpada_serve_hero_media', 0 );
