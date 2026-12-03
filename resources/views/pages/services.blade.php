@extends('layouts.app')
@section('title', 'Multi Location')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Amberwest keeps Multi Location on one screen so a local business team in Hanoi can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Location</h3><p>Job title, Booked for, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Location</h3><p>Account, Phone, City, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberwest</h3><p>Money record, Payer, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Role title, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Location</h3><p>Supplier, Item, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberwest</h3><p>Entry, Happened, File reference, Cost impact</p></div></a></div>
</div></section>
@endsection
