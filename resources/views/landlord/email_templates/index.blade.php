@extends('landlord.layout.main')

@section('content')
<section>
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex align-items-center">
        <h4 class="d-inline">Email Templates</h4>
      </div>
      <div class="card-body">
        @if(session()->has('message'))
          <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Name</th>
                <th>Key</th>
                <th>Subject</th>
                <th>Active</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($templates as $tpl)
                <tr>
                  <td>{{ $tpl->name }}</td>
                  <td><code>{{ $tpl->key }}</code></td>
                  <td>{{ $tpl->subject }}</td>
                  <td>
                    @if($tpl->is_active)
                      <span class="badge badge-success">Yes</span>
                    @else
                      <span class="badge badge-secondary">No</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('superadmin.email_templates.edit', $tpl->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection


