@extends('cms.parent')

@section('title', 'admin')

@section('main-title', 'index admin')

@section('sub-title', 'index admin')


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
.btn-edit { background: rgba(251,191,36,0.12); border-color: rgba(251,191,36,0.3); color: #fbbf24; }
.btn-edit:hover { background: rgba(251,191,36,0.25); border-color: #fbbf24; box-shadow: 0 0 10px rgba(251,191,36,0.3); }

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
                <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('admins.create') }}'">Add New admin</button>
               
                {{-- <h3 class="card-title">Country Table</h3> --}}

              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>



<tr>
    <th class="text-center" style="width: 10px">ID</th>
    <th class="text-center">first Name</th>
    <th class="text-center">last Name</th>
    <th class="text-center">imag</th>
    <th class="text-center"> gender</th>
    <th class="text-center">status</th>
    <th class="text-center">email</th>
    <th class="text-center">city Name</th>

    <th class="text-center" style="width: 40px">Action</th>
</tr>

                  </thead>
                  <tbody>
                @foreach ($admins as $admin)
<tr>

    <td>{{ $admin->id }}</td>
    <td>{{ $admin->user->first_name }}</td>
    <td>{{ $admin->user->last_name }}</td>
    <td>{{ $admin->user->email }}</td>
    <td>{{ $admin->user->gender }}</td>
    <td>{{ $admin->user->status }}</td>



    <td>
    <div style="display:flex; gap:8px; justify-content:center;">

{{-- 🗑 حذف --}}
<button type="button" class="icon-btn btn-delete" title="حذف"
    onclick="performDestroy({{ $admin->id }}, this)">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
        <polyline points="3 6 5 6 21 6"/>
        <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
        <path d="M10 11v6M14 11v6"/>
        <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
    </svg>
</button>
        {{-- ✏️ تعديل --}}
        <a href="{{ route('admins.edit', $admin->id) }}" class="icon-btn btn-edit" title="تعديل">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" width="16" height="16">
                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
        </a>

        {{-- 👁 عرض --}}
        <a href="{{ route('admins.show', $admin->id) }}" class="icon-btn btn-show" title="عرض">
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
              {{ $admins->links() }}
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


        confirmDestroy('/dashboard/admins/' + id, reference);
    }
</script>

@endsection
