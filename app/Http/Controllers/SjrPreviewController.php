<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SjrPreviewController extends Controller
{
    public function index(Request $request): Response|\Illuminate\Http\RedirectResponse
    {
        // SJR_SINGLE_WORKSPACE_V1: legacy public navigation uses the canonical workspace.
        if (!$request->boolean('embed')) {
            return redirect()->route('dashboard', array_filter([
                'job_id' => $request->integer('job_id'),
                'item_id' => $request->integer('item_id'),
            ]));
        }
        $path = resource_path('sjr/prototype.html');
        abort_unless(is_file($path), 404);
        $html = str_replace('__SJR_CSRF_TOKEN__', e(csrf_token()), file_get_contents($path));

        if ($request->boolean('embed')) {
            $embedCss = <<<'CSS'
<style id="job-workspace-embed">
html, body {
    margin: 0 !important;
    min-height: 0 !important;
    overflow-x: hidden !important;
}
body > .shell {
    display: block !important;
    width: 100% !important;
    min-height: 0 !important;
}
body > .shell > .side {
    display: none !important;
}
body > .shell > .content {
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
}
body > .shell > .content > .top {
    display: none !important;
}
body > .shell > .content > .main {
    width: 100% !important;
}
</style>
CSS;
            $html = str_replace('</head>', $embedCss . '</head>', $html);
        }

        return response($html, 200)->header('Content-Type', 'text/html; charset=UTF-8')->header('Cache-Control', 'no-store, private')->header('X-Content-Type-Options', 'nosniff');
    }
}
