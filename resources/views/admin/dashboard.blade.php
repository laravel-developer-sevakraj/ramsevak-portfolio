@extends('admin.adminlayout')

@section('body')

        <!-- Dashboard Content -->
        <div class="container-fluid p-4">

            <h3 class="mb-4">Dashboard Overview</h3>

            <div class="row g-4">


                <div class="col-md-3">
                 <div class="dashboard-card">
                <i class="bi bi-envelope"></i>
                 <h5>Messages</h5>
                <h3>{{ $totalContacts }}</h3>
                <p><a class="btn btn-success" href="/admin/contacts">View</a></p>
                 </div>
                </div>

                
           

            </div>

        </div>

        @endsection