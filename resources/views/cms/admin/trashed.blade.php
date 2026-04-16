@extends('cms.parent')

@section('title', 'city')

@section('main-title', 'index city')

@section('sub-title', 'index city')


@section('styles')
<style>
.icon-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px; height: 34px;
    border-radius: 8px;
    border: 1px solid transparent;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s ease;
    background: transparent;
}

/* 🗑 أحمر */
.btn-delete { background: rgba(239,68,68,0.12); border-color: rgba(239,68,68,0.3); color: #f87171; }
.btn-delete:hover { background: rgba(239,68,68,0.25); border-color: #f87171; box-shadow: 0 0 10px rgba(239,68,68,0.3); }

/* ✏️ أصفر */
.btn-restore { background: rgba(34,197,94,0.12); border-color: rgba(34,197,94,0.3); color: #22c55e; }
.btn-restore:hover { background: rgba(34,197,94,0.25); border-color: #22c55e; box-shadow: 0 0 10px rgba(34,197,94,0.3); }

/* 👁 سماوي */
.btn-show { background: rgba(34,211,238,0.12); border-color: rgba(34,211,238,0.3); color: #22d3ee; }
.btn-show:hover { background: rgba(34,211,238,0.25); border-color: #22d3ee; box-shadow: 0 0 10px rgba(34,211,238,0.3); }
</style>
@endsection

@section('content')

<div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('cities.create') }}'">Add New City</button>
                <a href="{{ route('cities.forceDeleteAll') }}" class="btn btn-danger">Delete All Trashed</a>
                {{-- <h3 class="card-title">Country Table</h3> --}}

              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>



<tr>
    <th class="text-center" style="width: 10px">ID</th>
    <th class="text-center">City Name</th>
    <th class="text-center">Code</th>
    <th class="text-center" style="width: 40px">Action</th>
</tr>

                  </thead>
                  <tbody>
                @foreach ($cities as $City)
<tr>

    <td>{{ $City->id }}</td>
    <td>{{ $City->city_name }}</td>
    <td>{{ $City->code }}</td>
    <td>
    <div style="display:flex; gap:8px; justify-content:center;">

{{-- 🗑 حذف نهائي --}}
<a href="{{ route('cities.forceDelete', $City->id) }}"
   class="icon-btn btn-delete"
   title="حذف نهائي">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
        <polyline points="3 6 5 6 21 6"/>
        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
        <path d="M10 11v6M14 11v6"/>
        <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
    </svg>
</a>
{{-- 🔄 استرجاع --}}
<form action="{{ route('cities.restore', $City->id) }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="icon-btn btn-restore" title="استرجاع">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
            <path d="M3 3v5h5"/>
        </svg>
    </button>
</form>

        {{-- 👁 عرض --}}
        <a href="{{ route('cities.show', $City->id) }}" class="icon-btn btn-show" title="عرض">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
                <path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </a>

    </div>
</td>
</tr>

                @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              {{-- <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul>
              </div> --}}
              {{ $cities->links() }}
            </div>

            <!-- /.card -->


            <!-- /.card -->
          </div>
          <!-- /.col -->

          <!-- /.col -->
        </div>
        <!-- /.row -->

        <!-- /.row -->

        <!-- /.row -->

        <!-- /.row -->

        <!-- /.row -->
      </div>

@endsection
@section('scripts')
<script>
    function performDestroy(id, reference) {


        confirmDestroy('/dashboard/cities/force-delete/' + id, reference);
    }
</script>

@endsection
