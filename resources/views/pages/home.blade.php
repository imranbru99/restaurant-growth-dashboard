@extends('layouts.app')
@section('title', 'Ridgedesk')
@section('meta_description', 'Ridgedesk in Austin: For restaurant in Austin, Ridgedesk uses Restaurant Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Restaurant</p>
<h1>Restaurant Growth Dashboard</h1>
<p>Ridgedesk in Austin: For restaurant in Austin, Ridgedesk uses Restaurant Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgedesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgedesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Growth Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Growth Dashboard</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Growth Dashboard</h3><p>Guest, Favourite dish, Usual covers, Contact</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgedesk</h3><p>Money record, Tax, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Person, Hours this week, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Growth Dashboard</h3><p>Supplier, Supplier contact, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgedesk</h3><p>Owner, Follow up, Witness, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgedesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-growth-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-growth-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
