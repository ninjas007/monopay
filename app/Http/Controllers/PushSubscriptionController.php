<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PushSubscriptionController extends Controller { public function __invoke(Request $request) { $data = $request->validate(['endpoint' => ['required', 'url'], 'public_key' => ['nullable', 'string'], 'auth_token' => ['nullable', 'string']]); $request->user()->pushSubscriptions()->updateOrCreate(['endpoint' => $data['endpoint']], $data); return response()->json(['message' => 'Notifikasi perangkat aktif.']); } }
