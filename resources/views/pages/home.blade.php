@extends('layouts.app')
@section('title', 'Boldwest')
@section('meta_description', 'Auckland is where Boldwest put Vendor Portal Business. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Local business</p>
<h1>Vendor Portal Business</h1>
<p>Auckland is where Boldwest put Vendor Portal Business. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldwest keeps</h2>
<p class="lede">These six books are the operating record for Vendor Portal Business. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Vendor Portal Business</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Vendor Portal Business</h3><p>Account, Phone, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldwest</h3><p>Money record, Payer, Net, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Role title, Hired, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Vendor Portal Business</h3><p>Supplier, Item, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldwest</h3><p>Entry, Time, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@vendor-portal-business.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@vendor-portal-business.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
