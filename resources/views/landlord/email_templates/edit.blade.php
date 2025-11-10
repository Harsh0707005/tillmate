@extends('landlord.layout.main')

@section('content')
<section>
  <div class="container-fluid">
    <div class="card">
      <div class="card-header d-flex align-items-center">
        <h4 class="d-inline">Edit Template</h4>
        <a href="{{ route('superadmin.email_templates.index') }}" class="btn btn-link ml-auto">Back</a>
      </div>
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="POST" action="{{ route('superadmin.email_templates.update', $template->id) }}">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name', $template->name) }}" required>
          </div>
          <div class="form-group">
            <label>Subject</label>
            <input type="text" class="form-control" name="subject" value="{{ old('subject', $template->subject) }}" required>
          </div>
          <div class="form-group">
            <label>Body</label>
            <textarea class="form-control" name="body" rows="12" required>{{ old('body', $template->body) }}</textarea>
            <small class="form-text text-muted">
              Available placeholders: {{ '{' }}{{ '{name}' }}{{ '}' }}, {{ '{' }}{{ '{billing_link}' }}{{ '}' }}, {{ '{' }}{{ '{invoice_link}' }}{{ '}' }}, {{ '{' }}{{ '{end_date}' }}{{ '}' }}, {{ '{' }}{{ '{login_link}' }}{{ '}' }}
            </small>
          </div>
          <div class="form-group form-check">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @if(old('is_active', $template->is_active)) checked @endif>
            <label class="form-check-label" for="is_active">Active</label>
          </div>
          <button type="submit" class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection


