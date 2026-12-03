@extends('layouts.app')
@section('title', 'Amberwest')
@section('meta_description', 'Amberwest keeps Multi Location on one screen so a local business team in Hanoi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Local business</p>
<h1>Multi Location</h1>
<p>Amberwest keeps Multi Location on one screen so a local business team in Hanoi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberwest keeps</h2>
<p class="lede">These six books are the operating record for Multi Location. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Location</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Location</h3><p>Account, Phone, City, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberwest</h3><p>Money record, Payer, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Role title, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Location</h3><p>Supplier, Item, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberwest</h3><p>Entry, Happened, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-location.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-location.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
