<?php
/**
 * SnippetCalls
 *
 * @package imageplus
 * @subpackage helper
 */

namespace TreehillStudio\ImagePlus\Helper;

/**
 * Rewrite the ImagePlus snippet calls of Image+ 2.x
 *
 * The type property is removed in Image+ 3.x and the tpl chunk is always used. A call is rewritten, so that it uses the
 * same chunk, returns the url or checks the image like before.
 */
class SnippetCalls
{
    const URL_CHUNK = 'ImagePlus.url';

    /**
     * Get the ImagePlus snippet calls in a content, including nested calls.
     *
     * @param string $content
     * @return array The calls with the keys start and call, the call is null, if it is not closed
     */
    public static function find(string $content): array
    {
        $calls = [];
        preg_match_all('/\[\[!?ImagePlus(?![\w.-])/', $content, $matches, PREG_OFFSET_CAPTURE);
        foreach ($matches[0] as $match) {
            $depth = 0;
            $call = null;
            preg_match_all('/\[\[|\]\]/', $content, $brackets, PREG_OFFSET_CAPTURE, $match[1]);
            foreach ($brackets[0] as $bracket) {
                $depth += ($bracket[0] === '[[') ? 1 : -1;
                if ($depth === 0) {
                    $call = substr($content, $match[1], $bracket[1] + 2 - $match[1]);
                    break;
                }
            }
            $calls[] = ['start' => $match[1], 'call' => $call];
        }
        return $calls;
    }

    /**
     * Split the inner part of a call into the snippet name with its output filters and the property segments.
     *
     * @param string $inner The call without the enclosing brackets
     * @return array|null Null, if the brackets or backticks are not balanced
     */
    protected static function split(string $inner)
    {
        $segments = [''];
        $depth = 0;
        $quoted = false;
        preg_match_all('/\[\[|\]\]|&amp;|./s', $inner, $tokens);
        foreach ($tokens[0] as $token) {
            if ($token === '[[') {
                $depth++;
            } elseif ($token === ']]') {
                $depth--;
            } elseif ($depth === 0 && $token === '`') {
                $quoted = !$quoted;
            } elseif ($depth === 0 && !$quoted && ($token === '&' || $token === '&amp;')) {
                $segments[] = '';
            }
            $segments[count($segments) - 1] .= $token;
        }
        return ($depth === 0 && !$quoted) ? $segments : null;
    }

    /**
     * Get the phpThumb options of a call, that are not used for the crop file.
     *
     * @param string $call
     * @return string[] The options
     */
    public static function getUnsupportedOptions(string $call): array
    {
        $unsupported = [];
        foreach ((array)self::split(substr($call, 2, -2)) as $segment) {
            if (preg_match('/^&(?:amp;)?\s*options\s*=\s*`(.*)`\s*$/s', $segment, $match)) {
                $unsupported = self::getUnsupportedParams($match[1]);
            }
        }
        return $unsupported;
    }

    /**
     * Get the phpThumb parameters, that are not used for the crop file. The crop file is only trimmed from its center,
     * so other zoom crop positions are not supported.
     *
     * @param string $phpThumbParams
     * @return string[] The names of the parameters and the unsupported zc values
     */
    public static function getUnsupportedParams(string $phpThumbParams): array
    {
        parse_str(str_replace('&amp;', '&', $phpThumbParams), $params);
        $unsupported = array_values(array_diff(array_keys($params), ['w', 'h', 'zc', 'f', 'q']));
        $zoomCrop = $params['zc'] ?? '';
        if (!is_string($zoomCrop) || !in_array(strtoupper($zoomCrop), ['', '0', '1', 'C'], true)) {
            $unsupported[] = 'zc' . (is_string($zoomCrop) ? '=' . $zoomCrop : '');
        }
        return $unsupported;
    }

    /**
     * Rewrite one call.
     *
     * @param string $call
     * @param callable $getOutputChunk Get the output chunk of a TV by its name, null if it is unknown
     * @return array With the key call for the (unchanged) call and the key error, if it has to be changed manually
     */
    public static function rewrite(string $call, callable $getOutputChunk): array
    {
        $manual = function (string $error) use ($call) {
            return ['call' => $call, 'error' => $error];
        };
        $segments = self::split(substr($call, 2, -2));
        if ($segments === null) {
            return $manual('The call could not be parsed.');
        }
        $head = array_shift($segments);
        if (strpos(explode(':', $head)[0], '@') !== false) {
            return $manual('The call uses a property set.');
        }
        $properties = [];
        foreach ($segments as $index => $segment) {
            if (!preg_match('/^&(?:amp;)?\s*([^=\s`]+)\s*=\s*`(.*)`\s*$/s', $segment, $match)) {
                return $manual('The call could not be parsed.');
            }
            // The last property with the same name is used
            $properties[$match[1]] = ['index' => $index, 'value' => $match[2]];
        }

        $type = $properties['type']['value'] ?? '';
        if (strpos($type, '[[') !== false) {
            return $manual('The type property is dynamic.');
        }
        $remove = ['type'];
        $tpl = null;
        $check = '';
        if ($type === 'check') {
            $remove[] = 'outputChunk';
            $remove[] = 'check';
            $check = '&check=`1`';
        } elseif ($type === 'tpl') {
            // An empty tpl property used the default chunk, in Image+ 3.x it returns the url
            if (($properties['tpl']['value'] ?? null) === '') {
                $remove[] = 'tpl';
            }
        } else {
            if ($type === 'thumb') {
                $tpl = self::URL_CHUNK;
            } else {
                // Without a type, the output chunk of the call or of the template variable was used
                if (isset($properties['outputChunk'])) {
                    $chunk = $properties['outputChunk']['value'];
                } elseif (($properties['value']['value'] ?? '') !== '') {
                    $chunk = '';
                } else {
                    $chunk = $getOutputChunk($properties['tvname']['value'] ?? '');
                    if ($chunk === null) {
                        return $manual('The output chunk of the template variable is unknown.');
                    }
                }
                $tpl = ($chunk !== '') ? $chunk : self::URL_CHUNK;
            }
            $remove[] = 'outputChunk';
        }

        // Keep the whitespace before the closing brackets
        $last = $segments ? end($segments) : $head;
        $end = substr($last, strlen(rtrim($last)));
        $tplIndex = ($tpl !== null && isset($properties['tpl'])) ? $properties['tpl']['index'] : null;
        $result = [];
        foreach ($segments as $index => $segment) {
            preg_match('/^&(?:amp;)?\s*([^=\s`]+)/', $segment, $match);
            if ($index === $tplIndex) {
                $result[] = substr($segment, 0, strpos($segment, '`') + 1) . $tpl . substr($segment, strrpos($segment, '`'));
            } elseif (!in_array($match[1], $remove) && !($tpl !== null && $match[1] === 'tpl')) {
                $result[] = $segment;
            }
        }
        $inner = $head . implode('', $result);
        $append = ($tpl !== null && $tplIndex === null) ? '&tpl=`' . $tpl . '`' : $check;
        if ($append !== '') {
            if (!$segments && strpos($head, '?') === false) {
                $inner = rtrim($inner) . '?';
            }
            $inner = rtrim($inner) . ((strpos($call, "\n") !== false) ? "\n" : ' ') . $append;
        }
        return ['call' => '[[' . rtrim($inner) . $end . ']]'];
    }
}
