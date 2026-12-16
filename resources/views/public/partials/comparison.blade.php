<section class="section service-suite" id="services">
    <div class="container">

        <!-- Section Heading -->
        <div class="expanded-section-heading services-heading">
            <div>
                <span class="section-label">Services &amp; solutions</span>
                <h2 class="section-title">
                    Compare services
                    <span class="text-gradient">side by side.</span>
                </h2>
            </div>

            <p class="section-copy">
                Compare our available development services and pricing plans in one transparent table.
            </p>
        </div>

        @php
            $serviceList = collect($services ?? [])
                ->filter(fn ($service) => (bool) $service->is_active)
                ->values();

            $servicePlanLists = $serviceList->map(fn ($service) =>
                collect($service->pricingPlans ?? [])
                    ->where('is_active', true)
                    ->sortBy('price')
                    ->values()
            );

            $maxPlanRows = max(
                1,
                (int) $servicePlanLists->map(fn ($plans) => $plans->count())->max()
            );

            $formatServicePrice = function ($amount, $currency = 'INR') {
                $currency = $currency ?: 'INR';

                return ($currency === 'INR' ? '₹' : $currency . ' ')
                    . number_format((float) $amount, 0);
            };
        @endphp

        @if ($serviceList->isNotEmpty())

            <!-- Main Comparison Table -->
            <p class="ptz-table-scroll-note">Swipe or scroll horizontally to compare all services.</p>
            <div class="service-compare-table-wrap" role="region" aria-label="Service pricing comparison" tabindex="0">
                <table class="service-compare-table" style="--ptz-service-count: {{ $serviceList->count() }};">
                    <thead>
                        <tr>
                            <th scope="col" class="compare-row-label">
                                <span class="table-heading-eyebrow">OVERVIEW</span>
                                <strong>Service details</strong>
                            </th>

                            @foreach ($serviceList as $service)
                                <th scope="col">
                                    <span class="compare-service-category">
                                        {{ $service->category?->name ?? 'Service' }}
                                    </span>

                                    <strong class="compare-service-name">
                                        {{ $service->name }}
                                    </strong>

                                    <p class="compare-service-description">
                                        {{ \Illuminate\Support\Str::limit(
                                            strip_tags($service->tagline ?: ($service->description ?? 'Professional solutions tailored to your business.')),
                                            180
                                        ) }}
                                    </p>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        <!-- Starting Price -->
                        <tr class="compare-starting-row">
                            <th class="compare-row-label">Starting price</th>

                            @foreach ($serviceList as $serviceIndex => $service)
                                @php
                                    $plans = $servicePlanLists->get($serviceIndex, collect());
                                    $starting = $plans->min('price') ?? $service->starting_price;
                                @endphp

                                <td data-service-name="{{ $service->name }}">
                                    @if (!is_null($starting))
                                        <strong class="compare-starting-price">
                                            {{ $formatServicePrice($starting, $service->currency ?? 'INR') }}
                                        </strong>
                                        <span class="compare-price-caption">Starting from</span>
                                    @else
                                        <span class="compare-unavailable">Contact for pricing</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>

                        <!-- Pricing Plans -->
                        @for ($planIndex = 0; $planIndex < $maxPlanRows; $planIndex++)
                            <tr>
                                <th class="compare-row-label">


                                    {{ ['Plan 1', 'Plan 2', 'Plan 3'][$planIndex] ?? 'Plan ' . ($planIndex + 1) }}
                                </th>

                                @foreach ($serviceList as $serviceIndex => $service)
                                    @php
                                        $plans = $servicePlanLists->get($serviceIndex, collect());
                                        $plan = $plans->get($planIndex);
                                    @endphp

                                    <td data-service-name="{{ $service->name }}">
                                        @if ($plan)
                                            <div class="compare-plan-name">
                                                {{ $plan->name }}

                                                @if ($plan->is_featured)
                                                    <span class="compare-popular">Popular</span>
                                                @endif
                                            </div>

                                            <div class="compare-plan-price">
                                                {{ $formatServicePrice(
                                                    $plan->price,
                                                    $plan->currency ?? $service->currency ?? 'INR'
                                                ) }}
                                            </div>

                                            @if ($plan->compare_at_price && $plan->compare_at_price > $plan->price)
                                                <del class="compare-old-price">
                                                    {{ $formatServicePrice(
                                                        $plan->compare_at_price,
                                                        $plan->currency ?? $service->currency ?? 'INR'
                                                    ) }}
                                                </del>
                                            @endif

                                            <div class="compare-plan-meta">
                                                <span>Delivery</span>
                                                <strong>
                                                    {{ $plan->delivery_days ? $plan->delivery_days . ' days' : 'To be agreed' }}
                                                </strong>
                                            </div>

                                            <div class="compare-plan-meta">
                                                <span>Revisions</span>
                                                <strong>
                                                    {{ $plan->unlimited_revisions ? 'Unlimited' : ($plan->revision_limit ?? 'To be agreed') }}
                                                </strong>
                                            </div>

                                            @if (is_array($plan->features) && count($plan->features))
                                                <ul class="compare-features">
                                                    @foreach (array_slice($plan->features, 0, 5) as $feature)
                                                        @php
                                                            $featureText = is_array($feature)
                                                                ? ($feature['name'] ?? $feature['title'] ?? '')
                                                                : $feature;
                                                        @endphp

                                                        @if (filled($featureText))
                                                            <li>
                                                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                                                    <path d="m4 10 4 4 8-8"
                                                                          stroke="currentColor"
                                                                          stroke-width="1.8"
                                                                          stroke-linecap="round"
                                                                          stroke-linejoin="round"/>
                                                                </svg>
                                                                <span>{{ $featureText }}</span>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @else
                                            <span class="compare-unavailable">Not available</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endfor

                        <!-- One Quote Button Per Service -->
                        <tr class="compare-cta-row">
                            <th class="compare-row-label">Next step</th>

                            @foreach ($serviceList as $service)
                                <td data-service-name="{{ $service->name }}">
                                    <a class="compare-choose"
                                       href="{{ route('contact') }}"
                                       aria-label="Request a quote for {{ $service->name }}">
                                        <span>Request a quote</span>
                                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M4 10h12m-5-5 5 5-5 5"
                                                  stroke="currentColor"
                                                  stroke-width="1.8"
                                                  stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>



        @else
            <p class="service-empty-state">
                Services are coming soon. Published and active services will appear here automatically.
            </p>
        @endif

        <p class="section-footnote">
            Plan details, deliverables and delivery timelines depend on the confirmed scope.
            Contact us for a tailored proposal.
        </p>

    </div>
</section>