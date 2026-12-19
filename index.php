<?php namespace y\log;

use Asset, Pages, State;
use const D, LOT, TEST;
use const EXTR_SKIP;
use function _exist, _global, x\page\x;
use function array_shift, defined, explode, trim;

// Create site link data to be used in navigation
$data[] = Pages::from($folder = LOT . D . 'page')->sort([1, 'title'])->not(function ($page) use ($state) {
    // Skip home page
    return '/' . trim($state->home ?? 'index', '/') === $page->route;
});

// Create site trace data to be used in navigation
$data[] = Pages::from((function ($folder, $of) {
    $r = [];
    $traces = explode('/', trim($of, '/'));
    while ($trace = array_shift($traces)) {
        $folder .= D . $trace;
        if ($file = _exist($folder . '.{' . x() . '}', 1)) {
            $r[] = $file;
        }
    }
    return $r;
})($folder, $link->path ?? ""));

_top('data', $data);

// Set page `type` to `Markdown` by default
if (null !== State::get('x.markdown') && !State::get('x.page.lot.type')) {
    State::set('x.page.lot.type', 'Markdown');
}

// Add CSS file to the `<head>` section…
Asset::set(__DIR__ . D . 'index' . (defined('TEST') && TEST ? '.' : '.min.') . 'css', 20);