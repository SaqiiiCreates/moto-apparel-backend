<?php

namespace Webkul\Admin\Http\Controllers\Marketing\Communications;

use App\Models\EmailTemplateMapping;
use Illuminate\Http\Request;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Marketing\Models\Template;

class EmailTemplateMappingController extends Controller
{
    public function index()
    {
        $types = config('email_templates.types');
        $templates = Template::where('status', 'active')->get();
        $mappings = EmailTemplateMapping::pluck('template_id', 'email_type');

        return view('admin::marketing.communications.email-template-mappings.index', compact('types', 'templates', 'mappings'));
    }

    public function update(Request $request)
    {
        foreach ($request->input('mappings', []) as $type => $templateId) {
            EmailTemplateMapping::updateOrCreate(
                ['email_type' => $type],
                ['template_id' => $templateId ?: null]
            );
        }

        return back()->with('success', 'Email template mappings updated.');
    }
}