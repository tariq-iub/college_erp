<?php
namespace Modules\Settings\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class InstitutionLogoService
{
    /** Reject active content and all external references before an SVG enters public storage. */
    public function validate(UploadedFile $file): void
    {
        if ($file->getMimeType() !== 'image/svg+xml') {
            $info = @getimagesize($file->getRealPath());
            if (! $info || ! in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true) || $info[0] > 8192 || $info[1] > 8192 || $info[0] * $info[1] > 25000000 || ($info['mime'] === 'image/webp' && (! function_exists('imagecreatefromwebp') || ! function_exists('imagepng')))) {
                throw ValidationException::withMessages(['logo' => 'Choose a valid JPG, PNG, WebP, or safe SVG image within the size limit.']);
            }
            return;
        }

        $xml = file_get_contents($file->getRealPath());
        if ($xml === false || preg_match('/<!\s*(?:DOCTYPE|ENTITY)|<\?(?!xml\s)/i', $xml)) $this->invalidSvg();
        $previous = libxml_use_internal_errors(true);
        try {
            $document = new \DOMDocument();
            if (! $document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) || strtolower($document->documentElement?->localName ?? '') !== 'svg' || $document->documentElement?->namespaceURI !== 'http://www.w3.org/2000/svg') $this->invalidSvg();
            $elements = ['svg', 'g', 'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'text', 'tspan', 'title', 'desc'];
            $attributes = ['xmlns', 'version', 'viewbox', 'width', 'height', 'x', 'y', 'x1', 'x2', 'y1', 'y2', 'cx', 'cy', 'r', 'rx', 'ry', 'd', 'points', 'fill', 'fill-rule', 'fill-opacity', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'stroke-dasharray', 'stroke-opacity', 'opacity', 'transform', 'id', 'class', 'style', 'font-family', 'font-size', 'font-weight', 'text-anchor', 'dominant-baseline', 'preserveaspectratio'];
            foreach ($document->getElementsByTagName('*') as $element) {
                if ($element->namespaceURI !== 'http://www.w3.org/2000/svg' || ! in_array(strtolower($element->localName), $elements, true)) $this->invalidSvg();
                foreach ($element->attributes as $attribute) {
                    if (! in_array(strtolower($attribute->name), $attributes, true) || preg_match('/url\s*\(|expression\s*\(|javascript\s*:|data\s*:|\/\*|[\\\\@<>]/i', $attribute->value)) $this->invalidSvg();
                }
            }
        } finally {
            libxml_clear_errors(); libxml_use_internal_errors($previous);
        }
    }

    private function invalidSvg(): never
    {
        throw ValidationException::withMessages(['logo' => 'The SVG contains unsupported elements or unsafe references. Use a simple SVG or a PNG, JPG, or WebP image.']);
    }
}
