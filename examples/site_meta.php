<?php
/**
 * Site Meta Information
 * 
 * A simple utility for managing and generating site metadata.
 * Provides a structured way to store site information and generate
 * short description texts.
 */

class SiteMeta {
    private array $meta = [];

    /**
     * Initialize site meta with default values
     */
    public function __construct(array $initialData = []) {
        $defaults = [
            'title' => '爱游戏',
            'url' => 'https://officiali-game.com.cn',
            'description' => '爱游戏官方平台 - 提供优质游戏体验',
            'keywords' => ['爱游戏', '游戏', '娱乐'],
            'language' => 'zh-CN',
            'charset' => 'UTF-8'
        ];

        $this->meta = array_merge($defaults, $initialData);
    }

    /**
     * Get a specific meta value
     */
    public function get(string $key): mixed {
        return $this->meta[$key] ?? null;
    }

    /**
     * Set a specific meta value
     */
    public function set(string $key, mixed $value): void {
        $this->meta[$key] = $value;
    }

    /**
     * Generate a short description text from meta data
     * 
     * @param int $maxLength Maximum length of the description
     * @return string Generated description
     */
    public function generateDescription(int $maxLength = 150): string {
        $parts = [];

        // Add title
        if (!empty($this->meta['title'])) {
            $parts[] = $this->meta['title'];
        }

        // Add description if available
        if (!empty($this->meta['description'])) {
            $parts[] = $this->meta['description'];
        }

        // Add keywords as comma-separated list
        if (!empty($this->meta['keywords'])) {
            $keywordStr = implode(', ', $this->meta['keywords']);
            $parts[] = "关键词: " . $keywordStr;
        }

        // Combine parts
        $fullText = implode(' - ', $parts);

        // Truncate if exceeds max length
        if (mb_strlen($fullText) > $maxLength) {
            $fullText = mb_substr($fullText, 0, $maxLength - 3) . '...';
        }

        return $fullText;
    }

    /**
     * Generate HTML meta tags
     */
    public function generateMetaTags(): string {
        $tags = [];

        // Charset
        $tags[] = '<meta charset="' . htmlspecialchars($this->meta['charset'] ?? 'UTF-8') . '">';

        // Description
        if (!empty($this->meta['description'])) {
            $tags[] = '<meta name="description" content="' . 
                     htmlspecialchars($this->meta['description']) . '">';
        }

        // Keywords
        if (!empty($this->meta['keywords'])) {
            $tags[] = '<meta name="keywords" content="' . 
                     htmlspecialchars(implode(', ', $this->meta['keywords'])) . '">';
        }

        return implode("\n    ", $tags);
    }

    /**
     * Get all meta data as array
     */
    public function toArray(): array {
        return $this->meta;
    }
}

// Example usage
$siteMeta = new SiteMeta();

// Generate and display short description
$description = $siteMeta->generateDescription(100);
echo "站点描述: " . $description . "\n";

// Display meta tags
echo "\nHTML Meta 标签:\n";
echo $siteMeta->generateMetaTags() . "\n";

// Access specific data
echo "\n站点信息:\n";
echo "标题: " . $siteMeta->get('title') . "\n";
echo "URL: " . $siteMeta->get('url') . "\n";
echo "语言: " . $siteMeta->get('language') . "\n";