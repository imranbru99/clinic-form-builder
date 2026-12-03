@extends('layouts.app')
@section('title', 'Boldandco')
@section('meta_description', 'Clinic Form Builder at Boldandco is how a Penang clinic opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Healthcare</p>
<h1>Clinic Form Builder</h1>
<p>Clinic Form Builder at Boldandco is how a Penang clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Form Builder</h3><p>Chart, Clinician, Fee, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Form Builder</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldandco</h3><p>Currency, Late fee, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Phone, Active, Review, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Form Builder</h3><p>Supplier SKU, Lead days, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldandco</h3><p>Witness, File reference, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
