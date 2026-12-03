@extends('layouts.app')
@section('title', 'Civicpoint')
@section('meta_description', 'Manila is where Civicpoint put Small Business Dashboard. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Local business</p>
<h1>Small Business Dashboard</h1>
<p>Manila is where Civicpoint put Small Business Dashboard. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicpoint keeps</h2>
<p class="lede">These six books are the operating record for Small Business Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Small Business Dashboard</h3><p>Job title, Booked for, Charge, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Small Business Dashboard</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicpoint</h3><p>Reference, Receipt sent, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Badge, Crew note, Emergency contact, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Small Business Dashboard</h3><p>Supplier, Item, Supplier SKU, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicpoint</h3><p>Entry, Happened, Time, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@small-business-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@small-business-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
