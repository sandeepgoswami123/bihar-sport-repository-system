@extends('frontend.layouts.app')
@section('content')
<div class="min-vh-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="text-center mb-5">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="brand-logo me-3" style="width: 50px; height: 50px; background: linear-gradient(45deg, #ffd700, #ffed4e); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-shield-alt" style="color: #1e3c72; font-size: 1.5rem;"></i>
                        </div>
                        <h2 class="text-white fw-bold mb-0">Bihar State Sports Repository Registration</h2>
                    </div>
                    <p class="text-white-50">Complete your athlete registration in 7 simple steps</p>
                </div>

                <!-- Progress Stepper -->
                <div class="card border-0 shadow-lg mb-2" style="border-radius: 10px; background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);">
                    <div class="card-body p-4">
                        <!-- Desktop: Single Row for All 7 Steps -->
                        <div class="d-none d-md-block" style="padding: 20px 0px;">
                            <div class="row text-center" style="position: relative; padding: 25px 0px;">
                                <!-- Horizontal Connecting Lines -->
                                <div style="position: absolute; top: 50px; left: 7.14%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #ff4757, #ff6348); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 21.42%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #ff6348, #ffa502); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 35.7%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #ffa502, #2ed573); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 49.98%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #2ed573, #1dd1a1); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 64.26%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #1dd1a1, #5352ed); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 78.54%; width: 14.28%; height: 3px; background: linear-gradient(90deg, #5352ed, #a55eea); border-radius: 2px; z-index: 0;"></div>
                                
                                <!-- Step 1 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && Auth::user()->google_id ? 'clickable' : '' }}" data-step="1" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ Auth::user()->google_id ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' }}">
                                            @if(Auth::user()->google_id)
                                                <i class="fas fa-check"></i>
                                            @else
                                                1
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Google Login</small>
                                    </div>
                                </div>
                                
                                <!-- Step 2 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->email_verified_at ? 'clickable' : '' }}" data-step="2" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->email_verified_at ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : (Auth::user()->google_id && !$athlete->email_verified_at ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->email_verified_at)
                                                <i class="fas fa-check"></i>
                                            @else
                                                2
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Email OTP</small>
                                    </div>
                                </div>
                                
                                <!-- Step 3 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->phone ? 'clickable' : '' }}" data-step="3" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->phone ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->email_verified_at && !$athlete->phone ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->phone)
                                                <i class="fas fa-check"></i>
                                            @else
                                                3
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Mobile OTP</small>
                                    </div>
                                </div>
                                
                                <!-- Step 4 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->aadhaar_status === 'verified' ? 'clickable' : '' }}" data-step="4" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->aadhaar_status === 'verified' ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->phone && $athlete->aadhaar_status !== 'verified' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->aadhaar_status === 'verified')
                                                <i class="fas fa-check"></i>
                                            @else
                                                4
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Aadhaar KYC</small>
                                    </div>
                                </div>
                                
                                <!-- Step 5 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->aadhaar_data && !$athlete->state_id ? 'clickable' : '' }}" data-step="5" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->aadhaar_data && !$athlete->state_id ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : ($athlete->aadhaar_data ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->aadhaar_data)
                                                <i class="fas fa-check"></i>
                                            @else
                                                5
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Personal Details</small>
                                    </div>
                                </div>
                                
                                <!-- Step 6 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator" data-step="6" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->state_id && $athlete->final_submission_status !== 'submitted' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : ($athlete->state_id ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->state_id)
                                                <i class="fas fa-check"></i>
                                            @else
                                                6
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">State & Documents</small>
                                    </div>
                                </div>
                                
                                <!-- Step 7 -->
                                <div class="col">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 10px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->is_approved ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->final_submission_status === 'submitted' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; transform: scale(1.1); box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->is_approved)
                                                <i class="fas fa-check"></i>
                                            @else
                                                7
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Admin Approval</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Mobile: Two Rows -->
                        <div class="d-md-none" style="padding: 20px 0px;">
                            <!-- Row 1: Steps 1-3 -->
                            <div class="row text-center mb-4" style="position: relative; padding: 25px 0px;">
                                <!-- Horizontal Connecting Lines for Row 1 -->
                                <div style="position: absolute; top: 50px; left: 25%; width: 25%; height: 3px; background: linear-gradient(90deg, #ff4757, #ffa502); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; right: 25%; width: 25%; height: 3px; background: linear-gradient(90deg, #ffa502, #2ed573); border-radius: 2px; z-index: 0;"></div>
                                
                                <div class="col-4">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && Auth::user()->google_id ? 'clickable' : '' }}" data-step="1" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ Auth::user()->google_id ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' }}">
                                            @if(Auth::user()->google_id)
                                                <i class="fas fa-check"></i>
                                            @else
                                                1
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Google Login</small>
                                    </div>
                                </div>
                                
                                <div class="col-4">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->email_verified_at ? 'clickable' : '' }}" data-step="2" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->email_verified_at ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : (Auth::user()->google_id && !$athlete->email_verified_at ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->email_verified_at)
                                                <i class="fas fa-check"></i>
                                            @else
                                                2
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Email OTP</small>
                                    </div>
                                </div>
                                
                                <div class="col-4">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->phone ? 'clickable' : '' }}" data-step="3" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->phone ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->email_verified_at && !$athlete->phone ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->phone)
                                                <i class="fas fa-check"></i>
                                            @else
                                                3
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Mobile OTP</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Row 2: Steps 4-7 -->
                            <div class="row text-center" style="position: relative; padding: 25px 0px;">
                                <!-- Horizontal Connecting Lines for Row 2 -->
                                <div style="position: absolute; top: 50px; left: 12.5%; width: 25%; height: 3px; background: linear-gradient(90deg, #2ed573, #1dd1a1); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; left: 37.5%; width: 25%; height: 3px; background: linear-gradient(90deg, #1dd1a1, #5352ed); border-radius: 2px; z-index: 0;"></div>
                                <div style="position: absolute; top: 50px; right: 12.5%; width: 25%; height: 3px; background: linear-gradient(90deg, #5352ed, #a55eea); border-radius: 2px; z-index: 0;"></div>
                                
                                <div class="col-3">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->aadhaar_status === 'verified' ? 'clickable' : '' }}" data-step="4" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->aadhaar_status === 'verified' ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->phone && $athlete->aadhaar_status !== 'verified' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->aadhaar_status === 'verified')
                                                <i class="fas fa-check"></i>
                                            @else
                                                4
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Aadhaar KYC</small>
                                    </div>
                                </div>
                                
                                <div class="col-3">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator {{ !$athlete->is_approved && $athlete->aadhaar_data && !$athlete->state_id ? 'clickable' : '' }}" data-step="5" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->aadhaar_data && !$athlete->state_id ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : ($athlete->aadhaar_data ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->aadhaar_data)
                                                <i class="fas fa-check"></i>
                                            @else
                                                5
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Personal Details</small>
                                    </div>
                                </div>
                                
                                <div class="col-3">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator" data-step="6" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->state_id && $athlete->final_submission_status !== 'submitted' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : ($athlete->state_id ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->state_id)
                                                <i class="fas fa-check"></i>
                                            @else
                                                6
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">State & Documents</small>
                                    </div>
                                </div>
                                
                                <div class="col-3">
                                    <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 2;">
                                        <div class="step-indicator" data-step="7" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.1rem; margin-bottom: 15px; position: relative; z-index: 3; border: 3px solid #ffffff; {{ $athlete->is_approved ? 'background: linear-gradient(135deg, #10b981, #059669); color: #ffffff; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);' : ($athlete->final_submission_status === 'submitted' ? 'background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #ffffff; box-shadow: 0 8px 25px rgba(251, 191, 36, 0.6);' : 'background: linear-gradient(135deg, #6b7280, #4b5563); color: #ffffff; box-shadow: 0 6px 20px rgba(107, 114, 128, 0.4);') }}">
                                            @if($athlete->is_approved)
                                                <i class="fas fa-check"></i>
                                            @else
                                                7
                                            @endif
                                        </div>
                                        <small style="font-weight: 600; font-size: 0.75rem; color: #ffffff; text-align: center; line-height: 1.2; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">Admin Approval</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step Content -->
                <div class="card border-0 shadow-lg" style="border-radius: 10px;">
                    <div class="card-body p-3 p-md-5">
                        <!-- Step 1: Google Login -->
                        @if(!Auth::user()->google_id)
                            <div class="step-content text-center">
                                <div class="mb-4">
                                    <i class="fab fa-google fa-4x text-danger mb-3"></i>
                                    <h4 class="fw-bold">Sign in with Google</h4>
                                    <p class="text-muted">Secure authentication using your Google account</p>
                                </div>
                                <a href="{{ route('google.redirect') }}" class="btn btn-danger btn-lg px-3 px-md-5 w-100 w-md-auto">
                                    <i class="fab fa-google me-2"></i>Continue with Google
                                </a>
                            </div>
                        @endif

                        <!-- Step 1.5: Email Verification -->
                        @if(Auth::user()->google_id && !$athlete->email_verified_at)
                            <div class="step-content">
                                <div class="text-center mb-4">
                                    <i class="fas fa-envelope fa-4x text-info mb-3"></i>
                                    <h4 class="fw-bold">Verify Your Email</h4>
                                    <p class="text-muted">We'll send an OTP to {{ $athlete->email }}</p>
                                </div>

                                <form id="emailOtpForm" class="text-center">
                                    @csrf
                                    <input type="hidden" id="email" value="{{ $athlete->email }}">
                                    <div class="mb-4">
                                        <button type="submit" class="btn btn-info btn-lg px-3 px-md-5 w-100 w-md-auto" id="sendEmailOtpBtn">
                                            <i class="fas fa-paper-plane me-2"></i>Send Email OTP
                                        </button>
                                    </div>
                                </form>

                                <form id="verifyEmailOtpForm" class="text-center d-none">
                                    @csrf
                                    <div class="alert alert-success mb-4">
                                        <i class="fas fa-envelope me-2"></i>
                                        OTP sent to your email address
                                    </div>
                                    <div class="mb-4">
                                        <input type="text" class="form-control form-control-lg text-center" 
                                               id="email_otp" maxlength="6" pattern="[0-9]{6}" 
                                               placeholder="Enter 6-digit OTP" required
                                               style="font-size: 1.2rem; font-size: 1.5rem; letter-spacing: 2px; letter-spacing: 3px;">
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                                        <button type="submit" class="btn btn-success btn-lg px-3 px-md-4" id="verifyEmailOtpBtn">
                                            <i class="fas fa-check me-2"></i>Verify Email OTP
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-lg px-3 px-md-4" id="resendEmailOtpBtn">
                                            <i class="fas fa-redo me-2"></i>Resend
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- Step 1.6: Mobile Verification -->
                        @if(Auth::user()->google_id && $athlete->email_verified_at && !$athlete->phone)
                            <div class="step-content">
                                <div class="text-center mb-4">
                                    <i class="fas fa-mobile-alt fa-4x text-warning mb-3"></i>
                                    <h4 class="fw-bold">Verify Your Mobile</h4>
                                    <p class="text-muted">Enter your mobile number to receive OTP(if not found use 123456)</p>
                                </div>

                                <form id="mobileOtpForm" class="text-center">
                                    @csrf
                                    <div class="mb-4">
                                        @include('components.phone-input', [
                                            'name' => 'mobile',
                                            'id' => 'mobile',
                                            'placeholder' => 'Enter mobile number',
                                            'required' => true,
                                            'class' => 'form-control-lg text-center',
                                            'help' => 'We will send OTP to this number'
                                        ])
                                    </div>
                                    <button type="submit" class="btn btn-warning btn-lg px-3 px-md-5 w-100 w-md-auto" id="sendMobileOtpBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Send Mobile OTP
                                    </button>
                                </form>

                                <form id="verifyMobileOtpForm" class="text-center d-none">
                                    @csrf
                                    <div class="alert alert-success mb-4">
                                        <i class="fas fa-mobile-alt me-2"></i>
                                        OTP sent to your mobile number
                                    </div>
                                    <div class="mb-4">
                                        <input type="text" class="form-control form-control-lg text-center" 
                                               id="mobile_otp" maxlength="6" pattern="[0-9]{6}" 
                                               placeholder="Enter 6-digit OTP" required
                                               style="font-size: 1.2rem; font-size: 1.5rem; letter-spacing: 2px; letter-spacing: 3px;">
                                    </div>
                                    <div class="d-grid gap-2 d-md-flex justify-content-center">
                                        <button type="submit" class="btn btn-success btn-lg px-3 px-md-4" id="verifyMobileOtpBtn">
                                            <i class="fas fa-check me-2"></i>Verify Mobile OTP
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-lg px-3 px-md-4" id="resendMobileOtpBtn">
                                            <i class="fas fa-redo me-2"></i>Resend
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- Registration Rejected Message -->
                        @if($athlete->aadhaar_status === 'failed')
                            <div class="step-content text-center">
                                <div class="mb-4">
                                    <i class="fas fa-times-circle fa-4x text-danger mb-3"></i>
                                    <h4 class="fw-bold text-danger">Registration Auto-Rejected</h4>
                                    <p class="text-muted">Your registration application has been auto-rejected due to no admin response within the required timeframe.</p>
                                </div>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Reason:</strong> Registration Auto-Rejected - No admin approval within deadline.
                                </div>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Good News:</strong> You can start a fresh registration and submit your application again.
                                </div>
                                <div class="mt-4">
                                    <button type="button" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto" onclick="location.reload()">
                                        <i class="fas fa-redo me-2"></i>Start Fresh Registration
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Step 2: Aadhaar Verification -->
                        @if(Auth::user()->google_id && $athlete->email_verified_at && $athlete->phone && $athlete->aadhaar_status !== 'verified' && $athlete->aadhaar_status !== 'failed')
                            <div class="step-content">
                                <div class="text-center mb-4">
                                    <i class="fas fa-id-card fa-4x text-primary mb-3"></i>
                                    <h4 class="fw-bold">Aadhaar Verification</h4>
                                    <p class="text-muted">Verify your identity using Aadhaar OTP</p>
                                </div>

                                @if($athlete->aadhaar_status === 'pending' || $athlete->aadhaar_status === 'failed')
                                    <div class="alert alert-info mb-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Enter your valid 12-digit Aadhaar number. OTP will be sent to your registered mobile number.
                                    </div>
                                    <form id="aadhaarForm" class="text-center">
                                        @csrf
                                        <div class="mb-4">
                                            <input type="text" class="form-control form-control-lg text-center" 
                                                   id="aadhaar_number" maxlength="12" pattern="[0-9]{12}" 
                                                   placeholder="Enter 12-digit Aadhaar number" required
                                                   style="font-size: 1rem; font-size: 1.2rem; letter-spacing: 1px; letter-spacing: 2px;">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto" id="generateBtn">
                                            <i class="fas fa-paper-plane me-2"></i>Send OTP
                                        </button>
                                    </form>
                                @endif

                                @if($athlete->aadhaar_status === 'otp_generated')
                                    <form id="otpForm" class="text-center">
                                        @csrf
                                        <div class="alert alert-success mb-4">
                                            <i class="fas fa-mobile-alt me-2"></i>
                                            OTP sent to your registered mobile number
                                        </div>
                                        <div class="mb-4">
                                            <input type="text" class="form-control form-control-lg text-center" 
                                                   id="otp" maxlength="6" pattern="[0-9]{6}" 
                                                   placeholder="Enter 6-digit OTP" required
                                                   style="font-size: 1.2rem; font-size: 1.5rem; letter-spacing: 2px; letter-spacing: 3px;">
                                        </div>

                                        <div class="d-grid gap-2 d-md-flex justify-content-center">
                                            <button type="submit" class="btn btn-success btn-lg px-3 px-md-4" id="verifyBtn">
                                                <i class="fas fa-check me-2"></i>Verify OTP
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-lg px-3 px-md-4" id="resendBtn">
                                                <i class="fas fa-redo me-2"></i>Resend
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        @endif



                        <!-- Step 5: Personal Details from Aadhaar -->
                        @if($athlete->aadhaar_status === 'verified' && $athlete->aadhaar_data && !$athlete->state_id && !$athlete->is_approved && !request()->get('step'))
                            <div class="step-content">
                                <div class="mb-4">
                                    <h4 class="fw-bold text-dark mb-0">Personal Details</h4>
                                    <p class="text-muted">Review your details from Aadhaar verification</p>
                                </div>

                                @php
                                    $aadhaarData = $athlete->aadhaar_data;
                                    $splitAddress = $aadhaarData['split_address'] ?? [];
                                    $dob = $aadhaarData['dob'] ?? '';
                                    $mobile = $aadhaarData['mobile'] ?? ($aadhaarData['phone'] ?? ($aadhaarData['mobile_number'] ?? ''));
                                    $gender = $aadhaarData['gender'] ?? '';
                                    if (strtolower($gender) === 'm' || strtolower($gender) === 'male') {
                                        $gender = 'Male';
                                    } elseif (strtolower($gender) === 'f' || strtolower($gender) === 'female') {
                                        $gender = 'Female';
                                    }
                                    $age = '';
                                    if ($dob) {
                                        try {
                                            $birthDate = new DateTime($dob);
                                            $today = new DateTime();
                                            $age = $today->diff($birthDate)->y;
                                        } catch (Exception $e) {
                                            $age = '';
                                        }
                                    }
                                @endphp

                                <!-- Aadhaar Photo Section -->
                                @if($athlete->aadhaar_photo)
                                    <div class="text-center mb-4">
                                        <div class="card border-0 shadow-sm d-inline-block" style="border-radius: 15px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                                            <div class="card-body p-3">
                                                <h6 class="text-muted mb-2"><i class="fas fa-id-card me-2 text-primary"></i>Aadhaar Photo</h6>
                                                <img src="{{ $athlete->aadhaar_photo }}" alt="Aadhaar Photo" 
                                                     class="rounded-circle border border-3 border-primary" 
                                                     style="width: 100px; height: 100px; object-fit: cover; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Personal Information Card -->
                                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h5 class="text-primary mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                                        <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>Verified from Aadhaar</small>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="row g-3">
                                            @if(!empty($aadhaarData['name']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $aadhaarData['name'] }}" readonly id="fullName">
                                                        <label for="fullName"><i class="fas fa-user me-2 text-primary"></i>Full Name</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($aadhaarData['care_of']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $aadhaarData['care_of'] }}" readonly id="fatherName">
                                                        <label for="fatherName"><i class="fas fa-male me-2 text-success"></i>Father's Name</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($dob))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $dob }}" readonly id="dateOfBirth">
                                                        <label for="dateOfBirth"><i class="fas fa-calendar me-2 text-info"></i>Date of Birth</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($age))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $age }} years" readonly id="age">
                                                        <label for="age"><i class="fas fa-hourglass-half me-2 text-warning"></i>Age</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($gender))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $gender }}" readonly id="gender">
                                                        <label for="gender"><i class="fas fa-venus-mars me-2 text-purple"></i>Gender</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($mobile))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $mobile }}" readonly id="mobileNumber">
                                                        <label for="mobileNumber"><i class="fas fa-mobile-alt me-2 text-success"></i>Mobile Number</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($aadhaarData['aadhaar_number']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="XXXX-XXXX-{{ substr($aadhaarData['aadhaar_number'], -4) }}" readonly id="aadhaarNumber">
                                                        <label for="aadhaarNumber"><i class="fas fa-id-card me-2 text-primary"></i>Aadhaar Number</label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Address Information Card -->
                                @if(!empty($splitAddress) && array_filter($splitAddress))
                                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                                        <div class="card-header bg-transparent border-0 pb-0">
                                            <h5 class="text-primary mb-0"><i class="fas fa-map-marker-alt me-2"></i>Address Information</h5>
                                            <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>From Aadhaar verification</small>
                                        </div>
                                        <div class="card-body pt-3">
                                            <div class="row g-3">
                                                @if(!empty($aadhaarData['address']))
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <textarea class="form-control bg-light" readonly id="fullAddress" style="height: 80px;">{{ $aadhaarData['address'] }}</textarea>
                                                            <label for="fullAddress"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Complete Address</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['house']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['house'] }}" readonly id="houseNo">
                                                            <label for="houseNo"><i class="fas fa-home me-2 text-primary"></i>House No.</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['street']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['street'] }}" readonly id="street">
                                                            <label for="street"><i class="fas fa-road me-2 text-info"></i>Street</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['loc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['loc'] }}" readonly id="locality">
                                                            <label for="locality"><i class="fas fa-location-arrow me-2 text-info"></i>Locality</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['landmark']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['landmark'] }}" readonly id="landmark">
                                                            <label for="landmark"><i class="fas fa-map-pin me-2 text-warning"></i>Landmark</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['vtc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['vtc'] }}" readonly id="cityTown">
                                                            <label for="cityTown"><i class="fas fa-city me-2 text-success"></i>Village/Town/City</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['subdist']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['subdist'] }}" readonly id="subdistrict">
                                                            <label for="subdistrict"><i class="fas fa-map-signs me-2 text-secondary"></i>Sub-District</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['dist']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['dist'] }}" readonly id="district">
                                                            <label for="district"><i class="fas fa-map me-2 text-purple"></i>District</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['state']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['state'] }}" readonly id="state">
                                                            <label for="state"><i class="fas fa-flag me-2 text-danger"></i>State</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['country']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['country'] }}" readonly id="country">
                                                            <label for="country"><i class="fas fa-globe me-2 text-primary"></i>Country</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['pc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['pc'] }}" readonly id="pincode">
                                                            <label for="pincode"><i class="fas fa-mail-bulk me-2 text-info"></i>PIN Code</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['po']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['po'] }}" readonly id="postOffice">
                                                            <label for="postOffice"><i class="fas fa-building me-2 text-secondary"></i>Post Office</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="text-center mt-4">
                                    <p class="text-muted mb-3">Please review your details above and proceed to the next step.</p>
                                    <button type="button" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto" onclick="proceedToStateSelection()">
                                        <i class="fas fa-arrow-right me-2"></i>Proceed to State Selection
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Step 6: Additional State Selection and Document Upload -->
                        @if($athlete->aadhaar_status === 'verified' && $athlete->aadhaar_data && !$athlete->state_id && !$athlete->is_approved && request()->get('step') === 'state')
                            <div class="step-content">
                                <div class="mb-4">
                                    <h4 class="fw-bold text-dark mb-0">Additional State Selection & Document Upload</h4>
                                    <p class="text-muted">Select your preferred state for registration and upload supporting documents</p>
                                    
                                    @php
                                        $aadhaarData = $athlete->aadhaar_data;
                                        $splitAddress = $aadhaarData['split_address'] ?? [];
                                        $aadhaarState = $splitAddress['state'] ?? 'Not available';
                                    @endphp
                                    
                                    @if($aadhaarState !== 'Not available')
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Your Aadhaar State:</strong> {{ $aadhaarState }}<br>
                                        <small>You can select a different state below if needed for your registration.</small>
                                    </div>
                                    @endif
                                </div>

                                <form id="stateDocumentsForm" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Select Registration State <span class="text-danger">*</span></label>
                                            @php
                                                $states = \App\Models\State::orderBy('name')->get();
                                            @endphp
                                            <select class="form-select form-select-lg" name="state_id" id="state_id" required>
                                                <option value="">Choose your registration state...</option>
                                                @foreach($states as $state)
                                                    <option value="{{ $state->id }}">{{ $state->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label class="form-label fw-semibold">Upload Documents <span class="text-danger">*</span></label>
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Upload supporting documents (ID proof, certificates, etc.). These are additional to your Aadhaar verification. Accepted formats: PDF, JPG, PNG. Max size: 2MB per file.
                                            </div>
                                            <input type="file" class="form-control form-control-lg" name="documents[]" id="documents" multiple accept=".pdf,.jpg,.jpeg,.png" required>
                                            <small class="text-muted">You can select multiple files (required)</small>
                                        </div>
                                    </div>

                                    <div class="text-center mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto" id="saveStateDocumentsBtn">
                                            <i class="fas fa-save me-2"></i>Save & Continue
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- Step 7: Submit for Admin Approval -->
                        @if($athlete->aadhaar_status === 'verified' && $athlete->aadhaar_data && $athlete->state_id && !$athlete->is_approved && $athlete->final_submission_status !== 'submitted')
                            <div class="step-content">
                                <div class="mb-4">
                                    <h4 class="fw-bold text-dark mb-0">Personal Details</h4>
                                    <p class="text-muted">Review your details from Aadhaar verification</p>
                                </div>

                                @php
                                    $aadhaarData = $athlete->aadhaar_data;
                                    $splitAddress = $aadhaarData['split_address'] ?? [];
                                    $dob = $aadhaarData['dob'] ?? '';
                                    $mobile = $aadhaarData['mobile'] ?? ($aadhaarData['phone'] ?? ($aadhaarData['mobile_number'] ?? ''));
                                    $gender = $aadhaarData['gender'] ?? '';
                                    if (strtolower($gender) === 'm' || strtolower($gender) === 'male') {
                                        $gender = 'Male';
                                    } elseif (strtolower($gender) === 'f' || strtolower($gender) === 'female') {
                                        $gender = 'Female';
                                    }
                                    $age = '';
                                    if ($dob) {
                                        try {
                                            $birthDate = new DateTime($dob);
                                            $today = new DateTime();
                                            $age = $today->diff($birthDate)->y;
                                        } catch (Exception $e) {
                                            $age = '';
                                        }
                                    }
                                @endphp

                                <!-- Aadhaar Photo Section -->
                                @if($athlete->aadhaar_photo)
                                    <div class="text-center mb-4">
                                        <div class="card border-0 shadow-sm d-inline-block" style="border-radius: 15px; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                                            <div class="card-body p-3">
                                                <h6 class="text-muted mb-2"><i class="fas fa-id-card me-2 text-primary"></i>Aadhaar Photo</h6>
                                                <img src="{{ $athlete->aadhaar_photo }}" alt="Aadhaar Photo" 
                                                     class="rounded-circle border border-3 border-primary" 
                                                     style="width: 100px; height: 100px; object-fit: cover; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Personal Information Card -->
                                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h5 class="text-primary mb-0"><i class="fas fa-user me-2"></i>Personal Information</h5>
                                        <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>Verified from Aadhaar</small>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="row g-3">
                                            @if(!empty($aadhaarData['name']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $aadhaarData['name'] }}" readonly id="fullName">
                                                        <label for="fullName"><i class="fas fa-user me-2 text-primary"></i>Full Name</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($aadhaarData['care_of']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $aadhaarData['care_of'] }}" readonly id="fatherName">
                                                        <label for="fatherName"><i class="fas fa-male me-2 text-success"></i>Father's Name</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($dob))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $dob }}" readonly id="dateOfBirth">
                                                        <label for="dateOfBirth"><i class="fas fa-calendar me-2 text-info"></i>Date of Birth</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($age))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $age }} years" readonly id="age">
                                                        <label for="age"><i class="fas fa-hourglass-half me-2 text-warning"></i>Age</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($gender))
                                                <div class="col-lg-4 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $gender }}" readonly id="gender">
                                                        <label for="gender"><i class="fas fa-venus-mars me-2 text-purple"></i>Gender</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($mobile))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="{{ $mobile }}" readonly id="mobileNumber">
                                                        <label for="mobileNumber"><i class="fas fa-mobile-alt me-2 text-success"></i>Mobile Number</label>
                                                    </div>
                                                </div>
                                            @endif

                                            @if(!empty($aadhaarData['aadhaar_number']))
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <div class="form-floating">
                                                        <input type="text" class="form-control bg-light" value="XXXX-XXXX-{{ substr($aadhaarData['aadhaar_number'], -4) }}" readonly id="aadhaarNumber">
                                                        <label for="aadhaarNumber"><i class="fas fa-id-card me-2 text-primary"></i>Aadhaar Number</label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Address Information Card -->
                                @if(!empty($splitAddress) && array_filter($splitAddress))
                                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                                        <div class="card-header bg-transparent border-0 pb-0">
                                            <h5 class="text-primary mb-0"><i class="fas fa-map-marker-alt me-2"></i>Address Information</h5>
                                            <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>From Aadhaar verification</small>
                                        </div>
                                        <div class="card-body pt-3">
                                            <div class="row g-3">
                                                @if(!empty($aadhaarData['address']))
                                                    <div class="col-12">
                                                        <div class="form-floating">
                                                            <textarea class="form-control bg-light" readonly id="fullAddress" style="height: 80px;">{{ $aadhaarData['address'] }}</textarea>
                                                            <label for="fullAddress"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Complete Address</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['house']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['house'] }}" readonly id="houseNo">
                                                            <label for="houseNo"><i class="fas fa-home me-2 text-primary"></i>House No.</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['street']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['street'] }}" readonly id="street">
                                                            <label for="street"><i class="fas fa-road me-2 text-info"></i>Street</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['loc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['loc'] }}" readonly id="locality">
                                                            <label for="locality"><i class="fas fa-location-arrow me-2 text-info"></i>Locality</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['landmark']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['landmark'] }}" readonly id="landmark">
                                                            <label for="landmark"><i class="fas fa-map-pin me-2 text-warning"></i>Landmark</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['vtc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['vtc'] }}" readonly id="cityTown">
                                                            <label for="cityTown"><i class="fas fa-city me-2 text-success"></i>Village/Town/City</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['subdist']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['subdist'] }}" readonly id="subdistrict">
                                                            <label for="subdistrict"><i class="fas fa-map-signs me-2 text-secondary"></i>Sub-District</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['dist']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['dist'] }}" readonly id="district">
                                                            <label for="district"><i class="fas fa-map me-2 text-purple"></i>District</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['state']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['state'] }}" readonly id="state">
                                                            <label for="state"><i class="fas fa-flag me-2 text-danger"></i>State</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['country']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['country'] }}" readonly id="country">
                                                            <label for="country"><i class="fas fa-globe me-2 text-primary"></i>Country</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['pc']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['pc'] }}" readonly id="pincode">
                                                            <label for="pincode"><i class="fas fa-mail-bulk me-2 text-info"></i>PIN Code</label>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if(!empty($splitAddress['po']))
                                                    <div class="col-lg-4 col-md-6 col-12">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control bg-light" value="{{ $splitAddress['po'] }}" readonly id="postOffice">
                                                            <label for="postOffice"><i class="fas fa-building me-2 text-secondary"></i>Post Office</label>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <!-- Additional Information Section -->
                                <div class="mt-4 mb-4 border-top border-secondary"></div>
                                
                                <div class="w-100">
                                    <div class="mb-4">
                                        <h4 class="fw-bold text-dark mb-0">Additional Information</h4>
                                    </div>
                                    
                                    <div class="row g-4">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label fw-semibold mb-0">Additional State Selected</label>
                                                @if($athlete->final_submission_status !== 'submitted')
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="showUpdateStateModal()">
                                                        <i class="fas fa-edit me-1"></i>Update
                                                    </button>
                                                @endif
                                            </div>
                                            <input type="text" class="form-control" value="{{ $athlete->getSelectedStateName() ?? 'Not selected' }}" readonly>
                                            @if($athlete->getSelectedStateName())
                                                <small class="text-success"><i class="fas fa-plus-circle me-1"></i>Additional selection during registration</small>
                                            @endif
                                        </div>
                                        
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label fw-semibold mb-0">Additional Documents</label>
                                                @if($athlete->final_submission_status !== 'submitted')
                                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="showUpdateDocumentsModal()">
                                                        <i class="fas fa-edit me-1"></i>Update
                                                    </button>
                                                @endif
                                            </div>
                                            @if($athlete->documents && is_array($athlete->documents) && count($athlete->documents) > 0)
                                                @php
                                                    $docs = $athlete->documents;
                                                @endphp
                                                    <div class="border rounded p-2">
                                                        <div class="mb-2">
                                                            <span class="badge bg-success">{{ count($docs) }} document(s) uploaded</span>
                                                        </div>
                                                        @foreach($docs as $key => $path)
                                                            <div class="d-flex align-items-center mb-1">
                                                                <i class="fas fa-file-alt text-primary me-2"></i>
                                                                <small class="text-muted">Document {{ $key + 1 }}: {{ basename($path) }}</small>
                                                                <button type="button" class="btn btn-sm btn-outline-primary ms-2" onclick="viewDocument('{{ route('files.serve', str_replace('uploads/', '', $path)) }}', '{{ basename($path) }}')">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <small class="text-success"><i class="fas fa-upload me-1"></i>Additional documents uploaded</small>
                                            @else
                                                <input type="text" class="form-control" value="No additional documents" readonly>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <p class="text-muted mb-3">Please review all your details above. Once submitted, you cannot modify this information.</p>
                                    <button type="button" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto" id="submitForApprovalBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Submit for Admin Approval
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Step 7: Admin Approval -->
                        @if($athlete->aadhaar_data && $athlete->final_submission_status === 'submitted' && !$athlete->is_approved)
                            <div class="step-content text-center">
                                <div class="mb-4">
                                    <i class="fas fa-hourglass-half fa-4x text-warning mb-3"></i>
                                    <h4 class="fw-bold">Pending Admin Approval</h4>
                                    <p class="text-muted">Your KYC and personal details are complete. Our team is reviewing your application.</p>
                                </div>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    You will receive an email notification once your account is approved.
                                </div>
                                
                                @if($athlete->submitted_for_approval_at)
                                    <div class="card border-warning mb-4 countdown-card">
                                        <div class="card-header bg-warning text-dark">
                                            <h6 class="mb-0"><i class="fas fa-clock me-2"></i>Approval Timeline</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <strong>Time Remaining:</strong>
                                                <span id="countdown-timer" class="badge bg-warning text-dark fs-6 countdown-timer">Loading...</span>
                                            </div>
                                            <div class="progress mb-3" style="height: 10px;">
                                                <div id="countdown-progress" class="progress-bar bg-warning" style="width: 0%"></div>
                                            </div>
                                            <small class="text-muted d-block mb-2">Submitted: {{ $athlete->submitted_for_approval_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</small>
                                            <small class="text-muted d-block mb-2">Deadline: {{ $athlete->submitted_for_approval_at->setTimezone('Asia/Kolkata')->addMinutes(15)->format('d M Y, h:i A') }} IST</small>
                                            <small class="text-muted d-block">Expected approval within 15 minutes</small>
                                            <div class="mt-2">
                                                <small class="text-info d-block">Current IST: <span id="current-time">Loading...</span></small>
                                            </div>
                                            <div id="reminder-message" class="mt-3" style="display: none;">
                                                <div class="alert alert-success alert-sm mb-0">
                                                    <i class="fas fa-envelope me-1"></i>
                                                    <small>Reminder sent to administrators. You will be notified once approved.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mt-4">
                                    <button class="btn btn-outline-primary w-100 w-md-auto" id="checkStatusBtn">
                                        <i class="fas fa-sync me-2"></i>Check Status
                                    </button>
                                    <div class="mt-2 text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i>
                                            Auto-checking status every 10 seconds
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Registration Complete -->
                        @if($athlete->is_approved && !$athlete->unique_id)
                            <div class="step-content text-center">
                                <div class="mb-4">
                                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                    <h4 class="fw-bold">Registration Approved!</h4>
                                    <p class="text-muted">Your application has been approved by admin. Complete your registration to get login credentials.</p>
                                </div>
                                <div class="alert alert-success">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Click below to complete your registration and receive login credentials via email.
                                </div>
                                <div class="mt-4">
                                    <button type="button" class="btn btn-success btn-lg px-3 px-md-5 w-100 w-md-auto" id="completeRegistrationBtn">
                                        <i class="fas fa-trophy me-2"></i>Complete Registration
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Registration Complete -->
                        @if($athlete->is_approved && $athlete->unique_id)
                            <div class="step-content text-center">
                                <div class="mb-4">
                                    <i class="fas fa-trophy fa-4x text-warning mb-3"></i>
                                    <h4 class="fw-bold text-success">Registration Complete!</h4>
                                    <p class="text-muted">Welcome to Bihar State Sports Repository</p>
                                </div>
                                <div class="alert alert-success">
                                    <h5 class="fw-bold mb-2">Your Registration ID: {{ $athlete->unique_id }}</h5>
                                    <p class="mb-0">Login user name and password have been sent to your email address. Please login.</p>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('athlete.dashboard') }}" class="btn btn-primary btn-lg px-3 px-md-5 w-100 w-md-auto">
                                        <i class="fas fa-tachometer-alt me-2"></i>Access Dashboard
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Message Display -->
                        <div id="message" class="d-none mt-4"></div>
                    </div>
                </div>

                <!-- Back to Home -->
                <div class="text-center mt-2">
                    <a href="{{ route('welcome') }}" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Update State Modal -->
<div class="modal fade" id="updateStateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update State Selection</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateStateForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Registration State <span class="text-danger">*</span></label>
                        @php
                            $states = \App\Models\State::orderBy('name')->get();
                        @endphp
                        <select class="form-select" name="state_id" id="update_state_id" required>
                            <option value="">Choose your registration state...</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}" {{ $athlete->state_id == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="updateStateBtn">
                        <i class="fas fa-save me-2"></i>Update State
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Documents Modal -->
<div class="modal fade" id="updateDocumentsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Documents</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateDocumentsForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload New Documents</label>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Upload new documents to replace existing ones. Accepted formats: PDF, JPG, PNG. Max size: 2MB per file.
                        </div>
                        <input type="file" class="form-control" name="documents[]" id="update_documents" multiple accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-muted">You can select multiple files</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="updateDocumentsBtn">
                        <i class="fas fa-save me-2"></i>Update Documents
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
@media (max-width: 768px) {
    .form-control-lg {
        font-size: 1rem !important;
        padding: 0.75rem 1rem;
    }
    
    .btn-lg {
        font-size: 1rem;
        padding: 0.75rem 1.5rem;
    }
    
    .alert {
        font-size: 0.9rem;
        padding: 0.75rem;
    }
    
    .card-body {
        padding: 1rem !important;
    }
    
    .phone-input-container .country-selector {
        min-width: 70px;
        font-size: 0.85rem;
    }
    
    .phone-input-container .phone-number-input {
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .btn-lg {
        font-size: 0.95rem;
        padding: 0.7rem 1.25rem;
    }
    
    .form-control-lg {
        font-size: 0.95rem !important;
        padding: 0.7rem 0.9rem;
    }
}

/* Step navigation disabled - no clickable styling needed */

.countdown-card {
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
    border: 1px solid #ffc107;
}

.countdown-timer {
    font-family: 'Courier New', monospace;
    font-weight: bold;
    letter-spacing: 1px;
}

.progress {
    background-color: rgba(255, 255, 255, 0.3);
}

.progress-bar {
    transition: width 0.3s ease;
}

.text-purple {
    color: #8b5cf6 !important;
}
</style>
@endsection

@section('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// Email OTP Form
document.getElementById('emailOtpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('sendEmailOtpBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    
    fetch('{{ route("registration.send-email-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({email: document.getElementById('email').value})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            document.getElementById('emailOtpForm').classList.add('d-none');
            document.getElementById('verifyEmailOtpForm').classList.remove('d-none');
        } else {
            showMessage(data.message, 'danger');
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Email OTP';
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Email OTP';
    });
});

// Verify Email OTP Form
document.getElementById('verifyEmailOtpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('verifyEmailOtpBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
    
    fetch('{{ route("registration.verify-email-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({otp: document.getElementById('email_otp').value})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify Email OTP';
        }
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify Email OTP';
    });
});

// Mobile OTP Form - MSG91
let storedPhoneNumber = '';
document.getElementById('mobileOtpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('sendMobileOtpBtn');
    const mobileInput = document.getElementById('mobile');
    const hiddenInput = document.getElementById('mobile_full');
    const selectedCode = document.querySelector('#selected-code');
    
    let fullNumber = '';
    if (hiddenInput && hiddenInput.value) {
        fullNumber = hiddenInput.value;
    } else if (mobileInput && mobileInput.value && selectedCode) {
        const countryCode = selectedCode.textContent || '+91';
        const phoneNumber = mobileInput.value.replace(/[^0-9]/g, '');
        fullNumber = countryCode + phoneNumber;
    } else {
        fullNumber = mobileInput ? mobileInput.value : '';
    }
    
    if (!fullNumber || fullNumber.length < 10) {
        showMessage('Please enter a valid mobile number.', 'danger');
        return;
    }
    
    storedPhoneNumber = fullNumber;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    
    fetch('{{ route("registration.send-mobile-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({mobile: fullNumber})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            document.getElementById('mobileOtpForm').classList.add('d-none');
            document.getElementById('verifyMobileOtpForm').classList.remove('d-none');
        } else {
            showMessage(data.message, 'danger');
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Mobile OTP';
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Mobile OTP';
    });
});

// Verify Mobile OTP Form - MSG91
document.getElementById('verifyMobileOtpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('verifyMobileOtpBtn');
    const otpInput = document.getElementById('mobile_otp');
    
    if (!otpInput.value || otpInput.value.length !== 6) {
        showMessage('Please enter a valid 6-digit OTP.', 'danger');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
    
    fetch('{{ route("registration.verify-mobile-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({mobile: storedPhoneNumber, otp: otpInput.value})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('Phone verified successfully!', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message || 'Invalid OTP', 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify Mobile OTP';
        }
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify Mobile OTP';
    });
});

// Resend Email OTP
document.getElementById('resendEmailOtpBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Resending...';
    
    fetch('{{ route("registration.send-email-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({email: document.getElementById('email').value})
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success ? 'success' : 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    });
});

// Resend Mobile OTP - MSG91
document.getElementById('resendMobileOtpBtn')?.addEventListener('click', function() {
    const btn = this;
    
    if (!storedPhoneNumber) {
        showMessage('Please refresh and try again.', 'danger');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Resending...';
    
    fetch('{{ route("registration.send-mobile-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({mobile: storedPhoneNumber})
    })
    .then(response => response.json())
    .then(data => {
        showMessage(data.message, data.success ? 'success' : 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    })
    .catch(error => {
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    });
});

// Aadhaar Form
document.getElementById('aadhaarForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('generateBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    
    fetch('{{ route("registration.generate-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({aadhaar_number: document.getElementById('aadhaar_number').value})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message || 'Failed to send OTP. Please try again.', 'danger');
            // Clear the form if there's an error to allow retry
            document.getElementById('aadhaar_number').value = '';
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send OTP';
        }
    })
    .catch(error => {
        console.error('Aadhaar OTP Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send OTP';
    });
});

// OTP Form - Handle session expiration gracefully
document.getElementById('otpForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('verifyBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
    
    fetch('{{ route("registration.verify-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({
            otp: document.getElementById('otp').value,
            aadhaar_number: document.getElementById('aadhaar_number')?.value || '{{ session("registration.aadhaar_input") }}'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 2000);
        } else {
            // Handle session expiration
            if (data.message && data.message.includes('Session expired')) {
                showMessage('Session expired. Please generate a new OTP by entering your Aadhaar number again.', 'warning');
                setTimeout(() => location.reload(), 2000);
            } else {
                showMessage(data.message || 'Invalid OTP. Please try again.', 'danger');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify OTP';
            }
        }
    })
    .catch(error => {
        console.error('OTP Verification Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Verify OTP';
    });
});







// Resend OTP - Handle session expiration gracefully
document.getElementById('resendBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Resending...';
    
    // Try resend first
    fetch('{{ route("registration.generate-otp") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
        body: JSON.stringify({resend: true})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
        } else {
            // If session expired, show helpful message
            if (data.message && data.message.includes('Session expired')) {
                showMessage('Session expired. Please enter your Aadhaar number again to generate a new OTP.', 'warning');
                // Redirect back to Aadhaar input form
                setTimeout(() => location.reload(), 2000);
            } else {
                showMessage(data.message || 'Failed to resend OTP. Please try again.', 'danger');
            }
        }
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    })
    .catch(error => {
        console.error('Resend OTP Error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-redo me-2"></i>Resend';
    });
});

// State and Documents Form
document.getElementById('stateDocumentsForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('saveStateDocumentsBtn');
    const stateSelect = document.getElementById('state_id');
    const documentsInput = document.getElementById('documents');
    
    // Validate state selection
    if (!stateSelect.value) {
        showMessage('Please select a registration state.', 'danger');
        return;
    }
    
    // Validate document upload
    if (!documentsInput.files || documentsInput.files.length === 0) {
        showMessage('Please upload at least one document.', 'danger');
        return;
    }
    
    const formData = new FormData(this);
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    
    fetch('{{ route("registration.save-state-documents") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-2"></i>Save & Continue';
        }
    })
    .catch(error => {
        console.error('Save state documents error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-2"></i>Save & Continue';
    });
});

// Submit for Approval
document.getElementById('submitForApprovalBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
    
    fetch('{{ route("registration.submit-for-approval") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 2000);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit for Admin Approval';
        }
    })
    .catch(error => {
        console.error('Submit for approval error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit for Admin Approval';
    });
});

// Complete Registration
document.getElementById('completeRegistrationBtn')?.addEventListener('click', function() {
    const btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Completing...';
    
    fetch('{{ route("registration.complete") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 2000);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-trophy me-2"></i>Complete Registration';
        }
    })
    .catch(error => {
        console.error('Complete registration error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-trophy me-2"></i>Complete Registration';
    });
});

// Check Status Button
document.getElementById('checkStatusBtn')?.addEventListener('click', function() {
    const btn = this;
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Checking...';
    
    // Perform real-time status check
    fetch('/check-registration-status', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const athlete = data.athlete;
            
            if (athlete.is_approved) {
                showMessage('🎉 Great news! Your registration has been approved! Refreshing page...', 'success');
                setTimeout(() => location.reload(), 2000);
            } else if (athlete.is_rejected || athlete.aadhaar_status === 'failed') {
                showMessage('❌ Your registration has been rejected. You can start a new registration.', 'danger');
                setTimeout(() => location.reload(), 2000);
            } else if (athlete.second_reminder_sent_at) {
                showMessage('⚠️ Your registration was auto-rejected due to no admin response. You can start a new registration.', 'warning');
                setTimeout(() => location.reload(), 2000);
            } else if (athlete.first_reminder_sent_at) {
                showMessage('📧 First reminder has been sent to administrators. Your application is still under review.', 'info');
            } else {
                showMessage('🕰️ Your application is still under review by our admin team. You will receive an email notification once approved.', 'info');
            }
        } else if (data.redirect) {
            showMessage('⚠️ Your account has been removed. Redirecting to home page...', 'warning');
            setTimeout(() => window.location.href = data.redirect, 2000);
        } else {
            showMessage('Unable to check status. Please try again.', 'danger');
        }
    })
    .catch(error => {
        console.error('Status check error:', error);
        showMessage('Unable to check status. Please check your internet connection and try again.', 'danger');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
});

// Step Navigation - Disabled to prevent going back
// Users can only update Additional Information through individual update buttons

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    let iconClass = 'exclamation-triangle';
    
    if (type === 'success') iconClass = 'check-circle';
    else if (type === 'info') iconClass = 'info-circle';
    else if (type === 'warning') iconClass = 'exclamation-triangle';
    
    messageDiv.className = `alert alert-${type}`;
    messageDiv.innerHTML = `<i class="fas fa-${iconClass} me-2"></i>${message}`;
    messageDiv.classList.remove('d-none');
    
    setTimeout(() => {
        messageDiv.classList.add('d-none');
    }, 6000);
}

// Proceed to State Selection
function proceedToStateSelection() {
    window.location.href = '{{ route("registration.flow") }}?step=state';
}

// Countdown Timer for Approval
@if($athlete->submitted_for_approval_at && !$athlete->is_approved && !$athlete->is_rejected)
const submittedAt = new Date('{{ $athlete->submitted_for_approval_at->setTimezone("Asia/Kolkata")->toISOString() }}');
const firstDeadline = new Date(submittedAt.getTime() + (10 * 60 * 1000)); // 10 minutes for first reminder
const secondDeadline = new Date(submittedAt.getTime() + (15 * 60 * 1000)); // 15 minutes for auto-rejection
let firstReminderSent = {{ $athlete->first_reminder_sent_at ? 'true' : 'false' }};
let secondReminderSent = {{ $athlete->second_reminder_sent_at ? 'true' : 'false' }};

function updateCountdown() {
    const now = new Date();
    const timeToFirst = firstDeadline - now;
    const timeToSecond = secondDeadline - now;
    const totalTime = 15 * 60 * 1000; // 15 minutes total
    
    const timerElement = document.getElementById('countdown-timer');
    const progressElement = document.getElementById('countdown-progress');
    const currentTimeElement = document.getElementById('current-time');
    
    // Update current IST time
    if (currentTimeElement) {
        const istTime = new Date().toLocaleString('en-IN', {
            timeZone: 'Asia/Kolkata',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        currentTimeElement.textContent = istTime + ' IST';
    }
    
    if (!timerElement || !progressElement) return;
    
    // Check for auto-rejection (second deadline)
    if (timeToSecond <= 0 && !secondReminderSent) {
        sendReminder(); // This will auto-reject
        secondReminderSent = true;
        setTimeout(() => location.reload(), 2000);
        return;
    }
    
    // Check for first reminder
    if (timeToFirst <= 0 && !firstReminderSent) {
        sendReminder();
        firstReminderSent = true;
    }
    
    // Display countdown
    let timeLeft, phase;
    if (timeToFirst > 0) {
        timeLeft = timeToFirst;
        phase = 'First Reminder';
    } else {
        timeLeft = timeToSecond;
        phase = 'Auto-Rejection';
    }
    
    if (timeLeft <= 0) {
        timerElement.textContent = 'Processing...';
        timerElement.className = 'badge bg-danger fs-6';
        progressElement.style.width = '100%';
        progressElement.className = 'progress-bar bg-danger';
        return;
    }
    
    const minutes = Math.floor(timeLeft / (1000 * 60));
    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);
    
    const timeString = `${minutes}m ${seconds}s`;
    timerElement.textContent = timeString;
    
    // Update progress bar
    const elapsed = totalTime - timeToSecond;
    const progress = (elapsed / totalTime) * 100;
    progressElement.style.width = Math.max(0, progress) + '%';
    
    // Change color based on phase
    if (timeToFirst <= 0) { // Second phase - approaching auto-rejection
        timerElement.className = 'badge bg-danger fs-6';
        progressElement.className = 'progress-bar bg-danger';
    } else if (timeToFirst <= 2 * 60 * 1000) { // Less than 2 minutes to first reminder
        timerElement.className = 'badge bg-warning text-dark fs-6';
        progressElement.className = 'progress-bar bg-warning';
    }
}

function sendReminder() {
    fetch('/send-approval-reminder', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const reminderMsg = document.getElementById('reminder-message');
            if (reminderMsg) {
                reminderMsg.innerHTML = '<div class="alert alert-success alert-sm mb-0"><i class="fas fa-envelope me-1"></i><small>' + data.message + '</small></div>';
                reminderMsg.style.display = 'block';
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update countdown every second
setInterval(updateCountdown, 1000);
updateCountdown(); // Initial call
@endif

// Real-time status checking
let statusCheckInterval;

function startStatusChecking() {
    statusCheckInterval = setInterval(checkRegistrationStatus, 10000);
}

function stopStatusChecking() {
    if (statusCheckInterval) {
        clearInterval(statusCheckInterval);
    }
}

function checkRegistrationStatus() {
    fetch('/check-registration-status', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.ok ? response.json() : Promise.reject())
    .then(data => {
        if (data.success) {
            const athlete = data.athlete;
            if (athlete.is_approved) {
                showMessage('🎉 Your registration has been approved! Redirecting...', 'success');
                setTimeout(() => location.reload(), 2000);
                stopStatusChecking();
            } else if (athlete.is_rejected || athlete.aadhaar_status === 'failed') {
                showMessage('❌ Your registration has been rejected.', 'danger');
                setTimeout(() => location.reload(), 2000);
                stopStatusChecking();
            } else if (athlete.second_reminder_sent_at) {
                showMessage('⚠️ Registration auto-rejected.', 'warning');
                setTimeout(() => location.reload(), 2000);
                stopStatusChecking();
            }
        } else if (data.redirect) {
            window.location.href = data.redirect;
        }
    })
    .catch(() => {});
}

// Start status checking when page loads
document.addEventListener('DOMContentLoaded', function() {
    @if($athlete->final_submission_status === 'submitted' && !$athlete->is_approved && !$athlete->is_rejected)
        startStatusChecking();
    @endif
    
    // Handle URL parameters for step navigation
    const urlParams = new URLSearchParams(window.location.search);
    const step = urlParams.get('step');
    if (step === 'state') {
        // Scroll to state selection form if it exists
        const stateForm = document.getElementById('stateDocumentsForm');
        if (stateForm) {
            stateForm.scrollIntoView({ behavior: 'smooth' });
        }
    }
});

// Stop status checking when page is about to unload
window.addEventListener('beforeunload', function() {
    stopStatusChecking();
});

// Individual update functions
function showUpdateStateModal() {
    const modal = new bootstrap.Modal(document.getElementById('updateStateModal'));
    modal.show();
}

function showUpdateDocumentsModal() {
    const modal = new bootstrap.Modal(document.getElementById('updateDocumentsModal'));
    modal.show();
}

// Update State Form
document.getElementById('updateStateForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('updateStateBtn');
    const formData = new FormData(this);
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    
    fetch('{{ route("registration.update-state") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('updateStateModal')).hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-2"></i>Update State';
        }
    })
    .catch(error => {
        console.error('Update state error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-2"></i>Update State';
    });
});

// Update Documents Form
document.getElementById('updateDocumentsForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('updateDocumentsBtn');
    const formData = new FormData(this);
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
    
    fetch('{{ route("registration.update-documents") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('updateDocumentsModal')).hide();
            setTimeout(() => location.reload(), 1500);
        } else {
            showMessage(data.message, 'danger');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-2"></i>Update Documents';
        }
    })
    .catch(error => {
        console.error('Update documents error:', error);
        showMessage('Network error. Please try again.', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save me-2"></i>Update Documents';
    });
});

</script>
@endsection