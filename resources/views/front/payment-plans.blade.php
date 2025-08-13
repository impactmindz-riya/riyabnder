@extends('layouts.app')

@section('content')
    <h1 class="text-center mt-3 h3">Payment and Plans</h1>
    <div class="text-center mt-2">
        <a href="#" class="cred text-decoration-underline">Custom Payment</a>
    </div>

    <div class="container my-4">
        <div class="row g-4 justify-content-center">
            @foreach($plans as $plan)
                @php
                    // We include expiry first, then the other features
                    $features = [
                       
                        'Images'            => $plan->images,
                        'Hot Deals'         => $plan->hot_deals,
                        'Sales'             => $plan->sale,
                        'Jobs'              => $plan->jobs,
                        'Videos'            => $plan->video,
                        'Home Page Banner'  => $plan->home_page_banner,
                        'Featured City'     => $plan->featured_city,
                        // 'Featured Category' => $plan->featured_category,
                         'Expires In (days)' => $plan->plan_expiry,
                    ];
                @endphp

                <div class="col-12 col-md-4">
                    <div class="card shadow-sm h-100" id="plan-{{ $plan->id }}">
                        <div class="card-header text-center">
                            <h5 class="mb-0">{{ $plan->plan_description }}</h5>
                        </div>

                        <div class="card-body d-flex flex-column">
                            {{-- Price --}}
                            <div class="text-center fw-bold mb-3">
                                {{ $plan->plan_price == 0
                                    ? 'Free 0'
                                    : "INR : {$plan->plan_price}"
                                }}
                            </div>

                            {{-- Features table --}}
                            <table class="table table-borderless mb-0 flex-grow-1">
                                <tbody>
                                @foreach($features as $label => $qty)
                                    <tr>
                                        <td class="align-middle">
                                            {{-- Only show an icon for the numeric features;
                                                 for “Expires In” you might prefer a clock icon instead --}}
                                            @if($label === 'Expires In (days)')
                                                <v-icon color="primary" class="me-2">
                                                    mdi-timer-sand
                                                </v-icon>
                                            @else
                                                <v-icon
                                                    color="{{ $qty > 0 ? 'green' : 'red' }}"
                                                    class="me-2"
                                                >
                                                    {{ $qty > 0
                                                        ? 'mdi-checkbox-marked-circle-outline'
                                                        : 'mdi-close-circle-outline'
                                                    }}
                                                </v-icon>
                                            @endif

                                            {{ $label }}
                                        </td>
                                        <td class="text-end align-middle">
                                            <b>{{ $qty > 0 ? $qty : 'No' }}</b>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            {{-- Buy button --}}
                            <div class="mt-4 text-center">
                                <button class="btn btn-outline-primary">
                                    BUY NOW
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
