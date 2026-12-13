<?php
declare(strict_types=1);

// Display corrections only. Preserve the photographer's original records.
function observation_name(string $name): string
{
    $name = trim(str_replace('_', ' ', $name));
    $names = [
        'm1' => 'Crab Nebula', 'm 1' => 'Crab Nebula',
        'andromeda' => 'Andromeda Galaxy', 'm31' => 'Andromeda Galaxy',
        'iris nebula' => 'Iris Nebula', 'bubble nubula' => 'Bubble Nebula',
        'cocoon nebular' => 'Cocoon Nebula',
    ];
    return $names[strtolower($name)] ?? preg_replace_callback('/^(ngc|ic|m)\s*(\d+)\b/i',
        static fn($m) => strtoupper($m[1]) . ' ' . $m[2], $name);
}

function public_observation(array $image): array
{
    $title = trim((string) ($image['title'] ?? ''));
    $object = trim((string) ($image['object_name'] ?? ''));
    $image['search_alias'] = $title . ' ' . $object;
    $image['title'] = observation_name($title ?: $object);
    $image['object_name'] = preg_match('/^(m|ic|ngc)\s*\d+$/i', $object)
        ? strtoupper(str_replace(' ', '', $object)) : observation_name($object);
    if (strcasecmp($image['title'], $image['object_name']) === 0) {
        $image['object_name'] = '';
    }
    if (in_array(strtolower(trim($image['exposure'] ?? '')), ['lots', 'unknown', 'n/a', '-'], true)) {
        $image['exposure'] = '';
    }
    return $image;
}

function observation_facts(array $image): array
{
    $facts = [];
    $name = $image['title'] . ' ' . $image['object_name'];
    if (preg_match('/\b(M|NGC|IC)\s*(\d+)\b/i', $name, $match)) {
        $facts['Catalogue'] = strtoupper($match[1]) . $match[2];
    }
    if (preg_match('/\b(Andromeda Galaxy|M\s*31)\b/i', $name)) {
        $facts = ['Catalogue' => 'M31', 'Constellation' => 'Andromeda', 'Distance' => '2.5 million light-years'];
    }
    foreach ($image['wikiFacts'] ?? [] as $fact) {
        $label = ucfirst(strtolower(trim($fact['label'] ?? '')));
        if (in_array($label, ['Distance', 'Constellation'], true) && !empty($fact['value'])) {
            $facts[$label] = $fact['value'];
        }
    }
    $exposure = trim($image['exposure'] ?? '');
    if (preg_match('/^(\d+)\s*[x×]\s*(\d+)\s*(s|sec|seconds?)(?:\s*@\s*ISO\s*\d+)?$/iu', $exposure, $m)) {
        $seconds = (int) $m[1] * (int) $m[2];
        if (is_int($seconds) && $seconds > 0) {
            $facts['Total integration'] = implode(' ', array_filter([
                intdiv($seconds, 3600) ? intdiv($seconds, 3600) . 'h' : '',
                intdiv($seconds % 3600, 60) ? intdiv($seconds % 3600, 60) . 'm' : '',
                $seconds % 60 ? ($seconds % 60) . 's' : '',
            ]));
        }
    } elseif ($exposure !== '') {
        $facts['Exposure'] = $exposure;
    }
    return $facts;
}
