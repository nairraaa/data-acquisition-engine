<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WebsiteService
{
    public function extract(string $url)
    {
        $response = Http::get($url);

        $html = $response->body();
        $emails = [];

        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();

        $dom->loadHTML($html);

        libxml_clear_errors();

        $title = $dom->getElementsByTagName('title')->item(0)?->textContent;

$description = null;

foreach ($dom->getElementsByTagName('meta') as $meta) {

    if ($meta->getAttribute('name') === 'description') {

        $description = $meta->getAttribute('content');

        break;
    }
}

$canonical = null;

$favicon = null;
$ogTitle = null;
$ogDescription = null;
$ogImage = null;


foreach ($dom->getElementsByTagName('link') as $link) {

    if (str_contains($link->getAttribute('rel'), 'icon')) {

        $favicon = $link->getAttribute('href');

        break;
    }

}

foreach ($dom->getElementsByTagName('meta') as $meta) {

    if ($meta->getAttribute('property') === 'og:title') {

        $ogTitle = $meta->getAttribute('content');

        break;
    }

}

foreach ($dom->getElementsByTagName('meta') as $meta) {

    if ($meta->getAttribute('property') === 'og:description') {

        $ogDescription = $meta->getAttribute('content');

        break;
    }

}

foreach ($dom->getElementsByTagName('meta') as $meta) {

    if ($meta->getAttribute('property') === 'og:image') {

        $ogImage = $meta->getAttribute('content');

        break;
    }

}

foreach ($dom->getElementsByTagName('link') as $link) {

    if ($link->getAttribute('rel') === 'canonical') {

        $canonical = $link->getAttribute('href');

        break;
    }
}

preg_match_all(
    '/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/',
    $html,
    $matches
);

$emails = array_values(array_unique($matches[0]));

preg_match_all(
    '/(?:\+62|62|0)[0-9\s\-]{8,15}/',
    $html,
    $matches
);

$phones = array_values(array_unique($matches[0]));

$socialMedia = [
    'instagram' => null,
    'facebook' => null,
    'linkedin' => null,
    'twitter' => null,
    'youtube' => null,
];

foreach ($dom->getElementsByTagName('a') as $link) {

    $href = $link->getAttribute('href');

    if (str_contains($href, 'instagram.com')) {
        $socialMedia['instagram'] = $href;
    }

    if (str_contains($href, 'facebook.com')) {
        $socialMedia['facebook'] = $href;
    }

    if (str_contains($href, 'linkedin.com')) {
        $socialMedia['linkedin'] = $href;
    }

    if (str_contains($href, 'twitter.com') || str_contains($href, 'x.com')) {
        $socialMedia['twitter'] = $href;
    }

    if (str_contains($href, 'youtube.com')) {
        $socialMedia['youtube'] = $href;
    }
}


return [
    'status' => $response->status(),
    'title' => html_entity_decode($title),
    'description' => html_entity_decode($description),
    'canonical' => $canonical,
    'favicon' => $favicon,
    'url' => $url,
    'open_graph' => [
    'title' => html_entity_decode($ogTitle),
    'description' => html_entity_decode($ogDescription),
    'image' => $ogImage,
    'emails' => $emails,
    'phones' => $phones,
    'social_media' => $socialMedia,
    ],
];
    }
}