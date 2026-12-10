<?php
/**
 * Parse
 *
 * @package imageplus
 * @subpackage helper
 */

namespace TreehillStudio\ImagePlus\Helper;

use modChunk;
use modX;

/**
 * Class Parse
 *
 * Parses a template with the @CHUNK, @FILE, @CODE and @INLINE bindings. pdoTools is used if it is installed.
 */
class Parse
{
    /**
     * The valid template bindings
     */
    private const BINDINGS = ['@CHUNK', '@FILE', '@CODE', '@INLINE'];

    /**
     * A reference to the modX instance
     * @var modX $modx
     */
    private $modx;

    /**
     * Parse constructor
     *
     * @param modX $modx A reference to the modX instance
     */
    public function __construct(modX $modx)
    {
        $this->modx = $modx;
    }

    /**
     * Get and parse a template. Without a binding the template is the name of a chunk.
     *
     * @param string $tpl The chunk name or a template with a binding, i.e. '@INLINE <img src="[[+url]]">'
     * @param array $properties The placeholders of the template
     * @return string
     */
    public function getChunk(string $tpl, array $properties = []): string
    {
        $tpl = trim($tpl);
        if ($tpl === '') {
            return '';
        }
        if ($pdoTools = $this->getPdoTools()) {
            return (string)$pdoTools->getChunk($tpl, $properties);
        }

        $type = '@CHUNK';
        $source = $tpl;
        if ($tpl[0] === '@' && preg_match('/^(@[A-Z]+)[ \t\r\n]+(.*)$/s', $tpl, $matches) && in_array($matches[1], self::BINDINGS, true)) {
            $type = $matches[1];
            $source = $matches[2];
        }

        switch ($type) {
            case '@FILE':
                $path = $this->modx->getOption('assets_path') . 'elements/chunks/';
                $file = realpath($path . $source);
                // Only files inside of the chunks folder are allowed
                $content = ($file && strpos($file, realpath($path) . DIRECTORY_SEPARATOR) === 0) ? file_get_contents($file) : false;
                return $content ? $this->process($content, $properties, $type . $source) : '';
            case '@CODE':
            case '@INLINE':
                return $this->process($source, $properties, $type);
            case '@CHUNK':
            default:
                return (string)$this->modx->getChunk($source, $properties);
        }
    }

    /**
     * Process the content as uncached chunk
     *
     * @param string $content
     * @param array $properties
     * @param string $name
     * @return string
     */
    private function process(string $content, array $properties, string $name): string
    {
        /** @var modChunk $chunk */
        $chunk = $this->modx->newObject('modChunk', ['name' => $name . '-' . uniqid()]);
        $chunk->setCacheable(false);
        return (string)$chunk->process($properties, $content);
    }

    /**
     * Get the pdoTools service if it is installed
     *
     * @return object|null
     */
    private function getPdoTools()
    {
        if (class_exists('pdoTools')) {
            return $this->modx->getService('pdoTools');
        }
        if (class_exists('ModxPro\PdoTools\CoreTools')) {
            return $this->modx->getService('ModxPro\PdoTools\CoreTools');
        }
        return null;
    }
}
