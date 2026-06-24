<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationFlowMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('welcome');
        }

        /** @var \App\Models\Athlete $athlete */
        $athlete = Auth::user();
        
        // If already approved, redirect to dashboard
        if ($athlete->is_approved) {
            return redirect()->route('dashboard');
        }
        
        // Determine current step and required step
        $currentStep = $this->getCurrentStep($athlete);
        $requiredRoute = $this->getRequiredRoute($currentStep);
        
        // If accessing wrong step, redirect to correct step
        if ($request->route()->getName() !== $requiredRoute) {
            return redirect()->route($requiredRoute);
        }
        
        return $next($request);
    }
    
    private function getCurrentStep($athlete)
    {
        // Step 1: Email verification
        if (!$athlete->email_verified_at) {
            return 1;
        }
        
        // Step 2: Mobile verification
        if (!$athlete->phone_verified_at) {
            return 2;
        }
        
        // Step 3: Aadhaar verification
        if ($athlete->aadhaar_status !== 'verified') {
            return 3;
        }
        
        // Step 4: State and documents
        if (!$athlete->state_id) {
            return 4;
        }
        
        // Step 5: Final submission
        if ($athlete->final_submission_status !== 'submitted') {
            return 5;
        }
        
        // Step 6: Waiting for approval
        return 6;
    }
    
    private function getRequiredRoute($step)
    {
        switch ($step) {
            case 1:
            case 2:
            case 3:
            case 4:
            case 5:
            case 6:
                return 'registration.flow';
            default:
                return 'registration.flow';
        }
    }
}