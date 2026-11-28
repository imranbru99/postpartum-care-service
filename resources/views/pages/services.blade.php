@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Afterglow provides daytime postpartum visits, overnight recovery support, meal prep logistics, light newborn care assistance, sibling help, and recovery planning consults across the Twin Cities Metro.</p>
        <div class="grid-3">
            @foreach([
                ['daytime-postpartum-visit','Daytime Postpartum Visit','https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-recovery-support','Overnight Recovery Support','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
                ['meal-prep-logistics','Meal Prep Logistics','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
                ['newborn-care-assist','Newborn Care Assistance','https://images.unsplash.com/photo-1493894473891-10fc1e5dbd22?auto=format&fit=crop&w=1600&q=80'],
                ['sibling-help','Sibling Help Hours','https://images.unsplash.com/photo-1566004100631-35d267a1170b?auto=format&fit=crop&w=1600&q=80'],
                ['recovery-plan-consult','Recovery Plan Consult','https://images.unsplash.com/photo-1489710437720-ebb67ec84dd2?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
