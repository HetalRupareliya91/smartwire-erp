<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\MessageTemplate;
use Illuminate\Http\Request;

class MessageTemplateController extends Controller
{
    public function index()
    {
        return view('message_template.template');
    }
    public function showlist()
    {
        $templateTypes = MessageTemplate::distinct()->pluck('template_type')->toArray();
        return view('message_template.all_message_template', compact('templateTypes'));
    }
    public function showedit($id)
    {
        $template = MessageTemplate::find($id);

        if (!$template) {
            return redirect()
                ->route('message_template.all_message_template')
                ->with('error', 'Template not found');
        }
        // dd($template);
        return view('message_template.edit_message_template', compact('template'));
    }
    public function showdetail($id)
    {
        $template = MessageTemplate::find($id);
        // dd($template);

        if (!$template) {
            return redirect()
                ->route('message_template.all_message_template')
                ->with('error', 'Template not found');
        }
        return view('message_template.view_message_template', compact('template'));
    }
}
