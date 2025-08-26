<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use DOMDocument;
use DOMXPath;

class SpecificationService
{
    /**
     * Parse SVG file and extract specification data
     */
    public function parseSvgSpecifications($svgContent)
    {
        $specifications = [];
        
        try {
            $dom = new DOMDocument();
            $dom->loadXML($svgContent);
            $xpath = new DOMXPath($dom);
            
            // Look for text elements that might contain specification data
            $textElements = $xpath->query('//text');
            
            foreach ($textElements as $textElement) {
                $text = trim($textElement->textContent);
                if (!empty($text)) {
                    // Try to parse specification format (e.g., "Property: Value")
                    if (strpos($text, ':') !== false) {
                        $parts = explode(':', $text, 2);
                        if (count($parts) == 2) {
                            $specifications[] = [
                                'property' => trim($parts[0]),
                                'value' => trim($parts[1])
                            ];
                        }
                    } else {
                        // If no colon, treat as property name
                        $specifications[] = [
                            'property' => $text,
                            'value' => ''
                        ];
                    }
                }
            }
            
            // If no text elements found, try to extract from other elements
            if (empty($specifications)) {
                $specifications = $this->extractFromOtherElements($xpath);
            }
            
        } catch (\Exception $e) {
            // If SVG parsing fails, return empty array
            return [];
        }
        
        return $specifications;
    }
    
    /**
     * Extract specifications from other SVG elements
     */
    private function extractFromOtherElements($xpath)
    {
        $specifications = [];
        
        // Look for tspan elements (common in SVG text)
        $tspanElements = $xpath->query('//tspan');
        foreach ($tspanElements as $tspan) {
            $text = trim($tspan->textContent);
            if (!empty($text)) {
                if (strpos($text, ':') !== false) {
                    $parts = explode(':', $text, 2);
                    if (count($parts) == 2) {
                        $specifications[] = [
                            'property' => trim($parts[0]),
                            'value' => trim($parts[1])
                        ];
                    }
                }
            }
        }
        
        return $specifications;
    }
    
    /**
     * Generate table HTML from specifications array
     */
    public function generateTableHtml($specifications)
    {
        if (empty($specifications)) {
            return '<p>No specifications available.</p>';
        }
        
        $html = '<table class="custom-tabs-table">';
        $html .= '<thead><tr class="custom-tabs-row custom-tabs-row-header">';
        $html .= '<th class="custom-tabs-cell custom-tabs-cell-bold">Property</th>';
        $html .= '<th class="custom-tabs-cell custom-tabs-cell-center custom-tabs-cell-bold">Value</th>';
        $html .= '</tr></thead>';
        $html .= '<tbody>';
        
        foreach ($specifications as $spec) {
            $html .= '<tr class="custom-tabs-row">';
            $html .= '<td class="custom-tabs-cell">' . htmlspecialchars($spec['property']) . '</td>';
            $html .= '<td class="custom-tabs-cell custom-tabs-cell-center">' . htmlspecialchars($spec['value']) . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody></table>';
        
        return $html;
    }
    
    /**
     * Parse CSV file and convert to specifications
     */
    public function parseCsvSpecifications($csvContent)
    {
        $specifications = [];
        $lines = explode("\n", $csvContent);
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $parts = str_getcsv($line);
                if (count($parts) >= 2) {
                    $specifications[] = [
                        'property' => trim($parts[0]),
                        'value' => trim($parts[1])
                    ];
                }
            }
        }
        
        return $specifications;
    }
    
    /**
     * Parse JSON file and convert to specifications
     */
    public function parseJsonSpecifications($jsonContent)
    {
        $specifications = [];
        $data = json_decode($jsonContent, true);
        
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $specifications[] = [
                    'property' => $key,
                    'value' => is_array($value) ? json_encode($value) : $value
                ];
            }
        }
        
        return $specifications;
    }
} 