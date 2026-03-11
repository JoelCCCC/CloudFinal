@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-4">Overview</h1>
    </div>

    <div class="row">
        {{-- Total Users Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number text-primary">{{ number_format($totalUsers) }}</h3>
                    <p class="stat-card-text">Total Users</p>
                    <span class="badge bg-light text-success rounded-pill">+{{ number_format($stats['totalUsersGrowth'], 1) }}% this month</span>
                </div>
            </div>
        </div>

        {{-- Active Users Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number text-success">{{ number_format($activeUsers) }}</h3>
                    <p class="stat-card-text">Active Users (30 days)</p>
                    {{-- Placeholder for this specific percentage --}}
                    <span class="badge bg-light text-success rounded-pill">+0.0% this month</span>
                </div>
            </div>
        </div>

        {{-- New Users Today Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number text-warning">{{ number_format($newUsersToday) }}</h3>
                    <p class="stat-card-text">New Users Today</p>
                    <span class="badge bg-light text-success rounded-pill">+{{ number_format($stats['newUsersVsYesterday'], 1) }}% vs yesterday</span>
                </div>
            </div>
        </div>

        {{-- Shared Accounts Card (Placeholder) --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number text-danger">0</h3>
                    <p class="stat-card-text">Shared Accounts</p>
                    <span class="badge bg-light text-success rounded-pill">+0.0% this week</span>
                </div>
            </div>
        </div>
        
        {{-- Total Account Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    {{-- This seems to be the same as Total Users, so we link it to the same data --}}
                    <h3 class="stat-card-number text-primary">{{ number_format($totalUsers) }}</h3>
                    <p class="stat-card-text">Total Account</p>
                    <span class="badge bg-light text-success rounded-pill">+{{ number_format($stats['totalUsersGrowth'], 1) }}% this month</span>
                </div>
            </div>
        </div>

        {{-- Budget plan Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number" style="color: #6f42c1;">{{ number_format($totalBudgets) }}</h3>
                    <p class="stat-card-text">Budget plan</p>
                    <span class="badge bg-light text-success rounded-pill">+{{ number_format($stats['budgetPlanGrowth'], 1) }}% this month</span>
                </div>
            </div>
        </div>
        
        {{-- Total Transactions Card --}}
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <h3 class="stat-card-number text-danger">{{ number_format($totalTransactions) }}</h3>
                    <p class="stat-card-text">Total Transactions</p>
                    {{-- Placeholder for this specific percentage --}}
                    <span class="badge bg-light text-success rounded-pill">+0.0% this month</span>
                </div>
            </div>
        </div>

    </div>
@endsection