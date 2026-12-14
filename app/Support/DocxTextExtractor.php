<?php

namespace App\Support;

use DOMDocument;
use DOMNode;
use DOMXPath;
use ZipArchive;

/**
 * Doc noi dung chu tu file .docx (khong can thu vien ngoai, chi can ext-zip va ext-dom).
 */
class DocxTextExtractor
{
    private const W_NS = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    /**
     * Tra ve noi dung van ban cua file .docx, hoac null neu khong doc duoc.
     */
    public static function extract(string $path): ?string
    {
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            return null;
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false || $xml === '') {
            return null;
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return null;
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', self::W_NS);

        $paragraphs = [];
        foreach ($xpath->query('//w:body//w:p') as $p) {
            $paragraphs[] = self::paragraphText($p);
        }

        $text = implode("\n", $paragraphs);
        // Gop nhieu dong trong lien tiep thanh toi da 1 dong trong
        $text = preg_replace("/\n{3,}/u", "\n\n", $text);
        $text = trim((string) $text);

        return $text === '' ? null : $text;
    }

    private static function paragraphText(DOMNode $node): string
    {
        $out = '';

        foreach ($node->childNodes as $child) {
            if ($child->namespaceURI !== self::W_NS) {
                continue;
            }

            switch ($child->localName) {
                case 't':
                    $out .= $child->textContent;
                    break;
                case 'tab':
                    $out .= "\t";
                    break;
                case 'br':
                case 'cr':
                    $out .= "\n";
                    break;
                case 'r':
                case 'hyperlink':
                case 'smartTag':
                case 'sdt':
                case 'sdtContent':
                case 'ins':
                    $out .= self::paragraphText($child);
                    break;
            }
        }

        return $out;
    }
}
