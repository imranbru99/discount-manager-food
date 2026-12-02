@extends('layouts.app')
@section('title', 'Ivorydesk')
@section('meta_description', 'Ivorydesk\'s Discount Manager Food is the restaurant record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Restaurant</p>
<h1>Discount Manager Food</h1>
<p>Ivorydesk\'s Discount Manager Food is the restaurant record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivorydesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivorydesk keeps</h2>
<p class="lede">These six books are the operating record for Discount Manager Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Discount Manager Food</h3><p>Ticket, Table, Covers, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Discount Manager Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivorydesk</h3><p>Money record, Net, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Hired, Active, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Discount Manager Food</h3><p>Supplier, Next delivery, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivorydesk</h3><p>Entry, What happened, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivorydesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@discount-manager-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@discount-manager-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
