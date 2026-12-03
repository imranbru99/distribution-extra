@extends('layouts.app')
@section('title', 'Amberpoint')
@section('meta_description', 'Distribution Extra is the operating desk Amberpoint uses in Singapore for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Local business</p>
<h1>Distribution Extra</h1>
<p>Distribution Extra is the operating desk Amberpoint uses in Singapore for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Amberpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Amberpoint keeps</h2>
<p class="lede">These six books are the operating record for Distribution Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Distribution Extra</h3><p>Job title, Booked for, Charge, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Distribution Extra</h3><p>Account, Phone, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Amberpoint</h3><p>Reference, Currency, Late fee, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Station, Review, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Distribution Extra</h3><p>Supplier, Item, Supplier SKU, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Amberpoint</h3><p>Entry, Happened, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Amberpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@distribution-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@distribution-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
