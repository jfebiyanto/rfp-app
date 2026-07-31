<?php

namespace App\Http\Controllers;

use App\Models\IntegrationConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class IntegrationConfigController extends Controller
{
    /**
     * Show the integration configuration form.
     */
    public function index()
    {
        $configs = IntegrationConfig::getAllConfigs();
        $hasPassword = !empty($configs['password']);

        return view('admin.integration.index', compact('configs', 'hasPassword'));
    }

    /**
     * Update the integration configuration.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'integration_hub_url' => 'nullable|string|max:500',
            'schedule_interval' => 'nullable|string|max:100',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:500',
        ]);

        // Update each config value
        foreach ($validated as $key => $value) {
            if ($key === 'password' && !empty($value)) {
                $value = Crypt::encryptString($value);
            }
            IntegrationConfig::setValue($key, $value ?? '');
        }

        return redirect()->route('admin.integration.index')
            ->with('success', 'Integration configuration updated successfully.');
    }
}
