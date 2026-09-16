@extends('layouts.app')

@section('content')
<div x-data="{ 
    currentSuggestion: 0, 
    hasReport: {{ !empty($riskData) ? 'true' : 'false' }}, 
    isOwner: {{ $workspace->owner_id === Auth::id() ? 'true' : 'false' }},
    generating: false,
    
    async generateReport() {
        if (this.generating || !this.isOwner) return;
        this.generating = true;
        try {
            const res = await fetch('{{ route('workspaces.risk', $workspace->id) }}?refresh=1', {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                window.location.reload();
            }
        } catch (e) {
            console.error('Report Generation Failed', e);
            this.generating = false;
        }
    }
}">
    <!-- Header -->
    <header class="page-header" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 2rem;">
        <div>
            <a href="{{ route('workspaces.show', $workspace->id) }}" style="display: inline-block; margin-bottom: 1rem; font-size: 0.875rem; font-weight: 800; color: var(--color-primary);">
                ← Return to Strategic Board
            </a>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div>
                    <h1 class="page-title" style="margin-bottom: 0;">Strategic AI Briefing</h1>
                    <p class="page-subtitle" style="text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.1em; font-weight: 800; margin-top: 0.5rem;">Ecosystem: {{ $workspace->name }} // Protocol: Tactical 1.5</p>
                </div>
            </div>
        </div>

        <div class="bento-box" x-show="hasReport" x-cloak style="padding: 1rem 2rem; display: flex; align-items: center; gap: 1.5rem; margin-bottom: 0;">
            @if(!empty($riskData) && $workspace->last_risk_assessment_at)
            <div style="text-align: right;">
                <p class="text-muted" style="text-transform: uppercase; font-size: 0.65rem; letter-spacing: 0.1em; font-weight: 800; margin: 0;">Last Intelligence Sync</p>
                <p style="font-size: 0.875rem; font-weight: 800; font-style: italic; margin: 0;">{{ $workspace->last_risk_assessment_at->format('F j, Y H:i T') }}</p>
            </div>
            <div style="width: 1px; height: 2.5rem; background-color: var(--color-border);"></div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 0.75rem; height: 0.75rem; border-radius: 50%; background-color: var(--color-success);"></div>
                <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-success); text-transform: uppercase; letter-spacing: 0.1em;">Active Audit</span>
            </div>
            
            <template x-if="isOwner">
                <button @click="generateReport()" class="btn btn-secondary" style="margin-left: 1rem; font-size: 0.65rem; padding: 0.5rem 1rem;" :disabled="generating">
                    Re-Generate
                </button>
            </template>
            @endif
        </div>
    </header>

    <!-- Option/Instruction Screen -->
    <div x-show="!hasReport && !generating" class="bento-box" style="text-align: center; padding: 4rem 2rem;" x-cloak>
        <div style="font-size: 3rem; margin-bottom: 1rem;">🛡️</div>
        <h2 style="font-size: 2rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">Gen AI Risk Assessment</h2>
        <p style="font-size: 1rem; color: var(--color-text-muted); max-width: 600px; margin: 0 auto 2rem; line-height: 1.6;">
            Leverage advanced neural networks to audit your workspace's tactical integrity. This AI-driven analysis evaluates temporal velocity, operational bottlenecks, and personnel distribution to uncover critical failure vectors before they manifest.
        </p>
        
        <template x-if="isOwner">
            <button @click="generateReport()" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">
                Generate Report Now
            </button>
        </template>
        <template x-if="!isOwner">
            <div style="padding: 1rem; background: var(--color-surface); border: 1px dashed var(--color-border); border-radius: var(--border-radius-md); display: inline-block;">
                <p style="font-size: 0.875rem; font-weight: 800; color: var(--color-text-muted); margin: 0;">Only the Workspace Owner can initialize the neural audit.</p>
            </div>
        </template>
    </div>

    <!-- Loading Screen -->
    <div x-show="generating" class="bento-box" style="text-align: center; padding: 5rem 2rem;" x-cloak>
        <div class="spinner" style="margin: 0 auto 1.5rem; width: 50px; height: 50px; border: 4px solid var(--color-border); border-top: 4px solid var(--color-primary); border-radius: 50%; animation: spin 1s linear infinite;"></div>
        <h3 style="font-size: 1.5rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 0.5rem;">Running Neural Audit...</h3>
        <p style="color: var(--color-text-muted); font-size: 1rem;">Scanning objectives, evaluating temporal integrity, and projecting risk vectors. This takes a few seconds.</p>
        <style>@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }</style>
    </div>

    <div x-show="hasReport && !generating" x-cloak class="bento-container bento-grid-3" style="grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Main Intelligence Wing (Left) -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Primary Operational Blocker -->
            <section>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <div style="width: 0.5rem; height: 2rem; background-color: var(--color-text-main); border-radius: 1rem;"></div>
                    <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Critical Operational Blocker</h4>
                </div>
                <div class="bento-box" style="padding: 3rem;">
                    <p style="font-size: 1.5rem; font-weight: 900; color: var(--color-text-main); font-style: italic; line-height: 1.4;">
                        "{{ $riskData['problem_description'] ?? 'No data' }}"
                    </p>
                    <div style="margin-top: 2rem; display: flex; align-items: center; gap: 1rem;">
                        <span class="badge {{ ($riskData['type'] ?? '') === 'Critical' ? 'badge-danger' : (($riskData['type'] ?? '') === 'Warning' ? 'badge-warning' : 'badge-success') }}" style="padding: 0.5rem 1rem; font-size: 0.75rem;">
                            {{ $riskData['type'] ?? 'Unknown' }} Status Alert
                        </span>
                        <p style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; font-style: italic; letter-spacing: 0.05em; margin: 0;">{{ $riskData['alarm'] ?? 'No alarm' }}</p>
                    </div>
                </div>
            </section>

            <!-- Tactical Suggestions Carousel -->
            @if(!empty($riskData['tactical_suggestions']))
            <section>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div style="width: 0.5rem; height: 2rem; background-color: var(--color-primary); border-radius: 1rem;"></div>
                        <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Neural Tactical Perspectives</h4>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <button @click="currentSuggestion = Math.max(0, currentSuggestion - 1)" class="btn btn-secondary" style="padding: 0.5rem 1rem;" :disabled="currentSuggestion === 0">
                            ←
                        </button>
                        <button @click="currentSuggestion = Math.min({{ count($riskData['tactical_suggestions']) - 1 }}, currentSuggestion + 1)" class="btn btn-secondary" style="padding: 0.5rem 1rem;" :disabled="currentSuggestion === {{ count($riskData['tactical_suggestions']) - 1 }}">
                            →
                        </button>
                    </div>
                </div>

                <div class="bento-box" style="padding: 0; overflow: hidden;">
                    <div style="display: flex; transition: transform 0.5s ease;" :style="'transform: translateX(-' + (currentSuggestion * 100) + '%)'">
                        @foreach($riskData['tactical_suggestions'] as $index => $suggest)
                        <div style="width: 100%; flex-shrink: 0; padding: 2rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                                <span class="badge badge-primary">{{ $suggest['perspective'] }} Framework</span>
                                <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Entry {{ $index + 1 }} // {{ count($riskData['tactical_suggestions']) }}</span>
                            </div>
                            <h5 style="font-size: 1.25rem; font-weight: 900; color: var(--color-text-main); font-style: italic; margin-bottom: 1rem;">{{ $suggest['suggestion'] }}</h5>
                            <p style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-muted); line-height: 1.6; font-style: italic;">{{ $suggest['details'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            <!-- Critical Weak Points Grid -->
            @php $weakPoints = $riskData['weak_points'] ?? $riskData['weak_areas'] ?? []; @endphp
            @if(!empty($weakPoints))
            <section>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <div style="width: 0.5rem; height: 2rem; background-color: var(--color-danger); border-radius: 1rem;"></div>
                    <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Critical Failure Vectors</h4>
                </div>
                <div class="bento-container bento-grid-2" style="grid-template-columns: 1fr 1fr;">
                    @foreach($weakPoints as $point)
                    <div class="bento-box" style="padding: 1.5rem;">
                        <p style="font-size: 0.875rem; font-weight: 700; color: var(--color-text-main); line-height: 1.5; font-style: italic; margin: 0;">⚠️ {{ $point }}</p>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif
        </div>

        <!-- Strategic Wing (Right) -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Professional Recognition Card -->
            @if(!empty($riskData['appreciation']))
            <section class="bento-box" style="border-top: 4px solid var(--color-success);">
                <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-success); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;">Operational Recognition</h4>
                <p style="font-size: 1rem; font-weight: 700; color: var(--color-text-muted); font-style: italic; line-height: 1.6; margin-bottom: 1.5rem;">{{ $riskData['appreciation'] }}</p>
                <hr style="border-color: var(--color-border); margin-bottom: 1rem;">
                <p style="text-align: center; font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Validated Strategic Excellence</p>
            </section>
            @endif

            <!-- Personnel Neural Directives -->
            @if(!empty($riskData['member_attributions']))
            <section>
                <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1rem;">Neural Personnel Directives</h4>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($riskData['member_attributions'] as $attr)
                    <div class="bento-box" style="padding: 1.5rem;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <div style="width: 2.5rem; height: 2.5rem; border-radius: 50%; background-color: var(--color-surface); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 900; color: var(--color-primary);">
                                {{ strtoupper(substr($attr['member_name'], 0, 1)) }}
                            </div>
                            <div>
                                <span style="font-size: 0.875rem; font-weight: 900; color: var(--color-text-main); text-transform: uppercase;">{{ $attr['member_name'] }}</span>
                                <p style="font-size: 0.65rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Tactical Asset</p>
                            </div>
                        </div>
                        <p style="font-size: 0.75rem; font-weight: 700; color: var(--color-text-muted); line-height: 1.5; font-style: italic; border-left: 2px solid var(--color-primary); padding-left: 1rem; margin: 0;">{{ $attr['insight'] }}</p>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- Audit Synchronization -->
            <section class="bento-box">
                <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 1.5rem;">Audit Infrastructure</h4>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Neural Precision</span>
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-primary); text-transform: uppercase; letter-spacing: 0.1em;">1.5 Ultra Sync</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Diagnostic Level</span>
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-main); text-transform: uppercase; letter-spacing: 0.1em;">Strategic Max</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Temporal Vector</span>
                        <span style="font-size: 0.65rem; font-weight: 800; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.1em;">{{ now()->format('H:i:s T') }}</span>
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem;">
                    <button onclick="window.print()" class="btn btn-secondary" style="width: 100%; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.65rem;">
                        Export Briefing
                    </button>
                    <a href="{{ route('workspaces.show', $workspace->id) }}" class="btn btn-primary" style="width: 100%; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.65rem;">
                        Return to Ecosystem
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
