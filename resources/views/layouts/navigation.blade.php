<?php
// If this file exists, replace its content with this simplified version:
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="bi bi-clipboard-data"></i> Support Tracker
        </a>
        
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-house"></i> Home
            </a>
            <a href="{{ route('handover') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left-right"></i> Handover
            </a>
            <a href="{{ route('reports') }}" class="btn btn-outline-light btn-sm">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout ({{ Auth::user()->name }})
                </button>
            </form>
        </div>
    </div>
</nav>