<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleSheetsService
{
    public function append(User $user, array $row): void
    {
        if (! $user->google_refresh_token || ! $user->spreadsheet_url) {
            throw new RuntimeException('Google belum terhubung atau spreadsheet belum diatur.');
        }

        $accessToken = $this->accessToken($user);
        $spreadsheetId = $this->spreadsheetId($user->spreadsheet_url);
        $range = config('services.google_sheets.range', 'Sheet1!A:F');

        Http::withToken($accessToken)->post("https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheetId}/values/{$range}:append", [
            'majorDimension' => 'ROWS',
            'values' => [$row],
        ])->throw();
    }

    public function accessToken(User $user): string
    {
        if ($user->google_access_token && $user->google_token_expires_at?->isFuture()) {
            return $user->google_access_token;
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $user->google_refresh_token,
            'grant_type' => 'refresh_token',
        ])->throw()->json();

        $user->forceFill([
            'google_access_token' => $response['access_token'],
            'google_token_expires_at' => now()->addSeconds($response['expires_in'] ?? 3600),
        ])->save();

        return $response['access_token'];
    }

    private function spreadsheetId(string $url): string
    {
        preg_match('#/spreadsheets/d/([a-zA-Z0-9_-]+)#', $url, $matches);
        if (! isset($matches[1])) {
            throw new RuntimeException('Link Google Spreadsheet tidak valid.');
        }

        return $matches[1];
    }
}
