<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\MessageTemplate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MessageTemplateController extends Controller
{
    /**
     * Get all message templates (role based)
     */
    public function getAllMessageTemplates(Request $request)
    {
        $user = Auth::guard('api')->user();
        $role = $user->role;
        $userId = $user->id;
        $createdBy = $user->created_by;

        // Selected SubAdmin (Admin view)
        $selectedSubAdminId = $request->query('selectedSubAdminId') ?? $userId;

        // Base Query
        $query = MessageTemplate::where('is_deleted', false);

        if ($role === 'sub-admin') {
            $query->where('created_by', $userId);
        }
        elseif ($role === 'admin' && !empty($selectedSubAdminId)) {
            $subAdmin = User::find($selectedSubAdminId);
            if ($subAdmin) {
                $query->where('created_by', $subAdmin->id);
            }
        }
        elseif ($role === 'staff') {
            $query->where('created_by', $createdBy);
        }

        // Filter by template type (optional)
        if ($request->filled('template_type')) {
            $query->where('template_type', $request->template_type);
        }

        $templates = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Message Template List',
            'data'    => $templates
        ], 200);
    }

    /**
     * Add message template
     */
    public function addMessageTemplate(Request $request)
    {
        $user = Auth::guard('api')->user();
        $userId = $user->id;
        $createdBy = $user->created_by;

        $validator = Validator::make($request->all(), [
            'template_type' => 'required|string|max:255',
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('message_templates', 'title')
                    ->where(function ($q) use ($request) {
                        return $q->where('template_type', $request->template_type)
                                 ->where('is_deleted', false);
                    }),
            ],
            'message_body' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // If admin selects sub-admin
        if (!empty($request->sub_admin_id)) {
            $userId = $request->sub_admin_id;
        }

        $template = MessageTemplate::create([
            'template_type' => $request->template_type,
            'title'         => $request->title,
            'message_body'  => $request->message_body,
            'is_active'     => $request->is_active ?? true,
            'created_by'    => $createdBy ?? $userId,
            'is_deleted'    => false,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Message Template added successfully.',
            'data'    => $template
        ], 200);
    }

    /**
     * Update message template
     */
    public function updateMessageTemplate(Request $request, $id)
    {
        try {
            $template = MessageTemplate::find($id);

            if (!$template || $template->is_deleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Message Template not found.'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'template_type' => 'required|string|max:255',
                'title' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('message_templates', 'title')
                        ->ignore($id)
                        ->where(function ($q) use ($request) {
                            return $q->where('template_type', $request->template_type)
                                     ->where('is_deleted', false);
                        }),
                ],
                'message_body' => 'required|string',
                'is_active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $template->update([
                'template_type' => $request->template_type,
                'title'         => $request->title,
                'message_body'  => $request->message_body,
                'is_active'     => $request->is_active ?? $template->is_active,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Message Template updated successfully.',
                'data'    => $template
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to update Message Template.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function getMessageTemplateById($id)
{
    $template = MessageTemplate::where('is_deleted', false)->find($id);

    if (!$template) {
        return response()->json([
            'status' => false,
            'message' => 'Message Template not found'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $template
    ], 200);
}

    /**
     * Soft delete message template
     */
    public function deleteMessageTemplate($id)
    {
        try {
            $template = MessageTemplate::find($id);

            if (!$template || $template->is_deleted) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Message Template not found.'
                ], 404);
            }

            $template->update([
                'is_deleted' => true
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Message Template deleted successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to delete Message Template.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
