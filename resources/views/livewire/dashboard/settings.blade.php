@extends('layouts.app')

@section('Settings', 'Settings')
@section('admin', true)
@section('page-class', 'dashboard-page')

@section('content')
<div class="d-flex dashboard tutee">
    <div class="sidebar col-2 nav flex-column me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
        <ul>
            <li class="name">Hello {{ Auth::user()->full_name() }},</li>

            <li class="nav-item">
                <a class="nav-link active" id="v-pills-overview-tab" data-bs-toggle="pill" data-bs-target="#v-pills-overview" type="button" role="tab" aria-controls="v-pills-overview" aria-selected="true">Overview</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="v-pills-clockin-tab" data-bs-toggle="pill" data-bs-target="#v-pills-clockin" type="button" role="tab" aria-controls="v-pills-clockin" aria-selected="false">Clock In</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="v-pills-calendar-tab" data-bs-toggle="pill" data-bs-target="#v-pills-calendar" type="button" role="tab" aria-controls="v-pills-calendar" aria-selected="false">Calendar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">Messages</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">Settings</a>
            </li>
        </ul>
    </div>

    <div class="tab-content col-10" id="v-pills-tabContent">
        <div class="tab-pane fade show active" id="v-pills-overview" role="tabpanel" aria-labelledby="v-pills-overview-tab">This is some placeholder content the Home tab's associated content. Clicking another tab will toggle the visibility of this one for the next. The tab JavaScript swaps classes to control the content visibility and styling. You can use it with tabs, pills, and any other .nav-powered navigation.</div>
        <div class="tab-pane fade" id="v-pills-clockin" role="tabpanel" aria-labelledby="v-pills-clockin-tab">2</div>
        <div class="tab-pane fade" id="v-pills-calendar" role="tabpanel" aria-labelledby="v-pills-calendar-tab">3</div>
        <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">4</div>
        <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">4</div>
    </div>
</div>
@stop
