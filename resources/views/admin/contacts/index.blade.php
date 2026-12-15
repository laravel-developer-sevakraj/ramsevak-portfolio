@extends('admin.adminlayout')

@section('body')

<section class="py-5">
    <div class="container-fluid px-4">

        <h2 class="mb-4 fw-bold">Contact Messages</h2>

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th style="min-width: 350px;">Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($contacts as $contact)

                            <tr>
                                <td>{{ $contact->id }}</td>

                                <td>{{ $contact->name }}</td>

                                <td style="min-width: 180px; overflow-wrap: anywhere;">
                                    {{ $contact->email }}
                                </td>

                                <td style="min-width: 120px;">
                                    {{ $contact->phone }}
                                </td>

                                <td style="min-width: 350px; white-space: normal; overflow-wrap: anywhere;">
                                    {{ $contact->message }}
                                </td>

                                <td style="min-width: 110px;">
                                    {{ $contact->created_at->format('d-m-Y') }}
                                </td>
                            </tr>

                            @empty

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    No Contact Messages Found
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection