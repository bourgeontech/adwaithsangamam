@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Title -->
    <div class="row">
        <div class="col-sm-12">
            <div class="page-title-box">
                <div class="row">
                    <div class="col">
                        <h4 class="page-title">Devotee Registration Management</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">Devotee Registrations</li>
                        </ol>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary bg-purple">
                            Go Back <i data-feather="arrow-left" class="align-self-center icon-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- List Card -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fas fa-list me-2"></i>List Of Devotee Registrations
                    </h4>
                </div>   

                <div class="card-body">
                    <form action="{{ route('registrations.index') }}" method="get">  

                        <!-- ? Added Dropdown Filter -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <select name="devotee_type_id" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Select Devotee Type --</option>
                                    @foreach($devoteeTypes as $type)
                                        <option value="{{ $type->id }}"
                                            {{ request()->devotee_type_id == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <select name="registration_mode" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Koti Kumkumarchana: Online/Offline --</option>
                                    <option value="Online" {{ request()->registration_mode == 'Online' ? 'selected' : '' }}>Online</option>
                                    <option value="Offline" {{ request()->registration_mode == 'Offline' ? 'selected' : '' }}>Offline</option>
                                </select>
                            </div>
                        </div>

                        <!-- Existing Search -->
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="keyword"
                                   value="{{ request()->keyword ?? '' }}"
                                   placeholder="Search by name / phone / email / devotee type /pincode ">
                            <div class="input-group-append">
                                <button class="btn btn-pink" type="submit">Search</button>
                                <a class="btn btn-orange" href="{{ route('registrations.index') }}">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    @if(session('success'))
                      <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif

                    {{-- Display info bar --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">
                            &#9989; Tick to show on public page &mdash; order of ticking = display order
                        </small>
                        <span class="badge" id="tickCount" style="background:#6c63ff;color:#fff;font-size:13px;">
                            0 selected
                        </span>
                    </div>

                    {{--
                        IMPORTANT: This form is intentionally NOT wrapped around the table.
                        HTML does not allow nested <form> tags, and the table below contains
                        a per-row Delete <form>. Nesting forms causes browsers to flatten them,
                        which was leaking the Delete form's _method=DELETE hidden field into
                        this form's submission ? turning "Save Display Selection" into a
                        DELETE request. Keeping this form separate (JS builds its inputs from
                        the checkboxes, which are NOT inside this form) fixes that.
                    --}}
                    <form method="POST" action="{{ route('registrations.saveDisplay') }}" id="displayForm">
                        @csrf
                        <input type="hidden" name="start_from" value="{{ $maxDisplayOrder }}">
                        {{-- Hidden inputs populated by JS in tick order --}}
                        <div id="orderedInputs"></div>

                        {{-- Track which IDs are on this page, so save only resets this page's ticks --}}
                        @foreach($devotees as $devotee)
                            <input type="hidden" name="page_ids[]" value="{{ $devotee->id }}">
                        @endforeach

                        {{-- Save Button (placed above the table on purpose ? table is outside this form) --}}
                        <div class="mb-3 text-end">
                            <button type="submit" class="btn btn-success px-5 fw-bold">
                                &#128190; Save Display Selection
                            </button>
                        </div>
                    </form>

                    {{-- Table lives OUTSIDE displayForm now ? checkboxes are read by JS, not form serialization --}}
                    <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr class="table-dark">
                                        <th class="text-white">#</th>
                                        <th class="text-white">Photo</th>
                                        <th class="text-white">Unique ID</th>
                                        <th class="text-white">Name</th>
                                        <th class="text-white">Devotee Type</th>
                                        <th class="text-white">Attending For </th>
                                        <th class="text-white">Phone</th>
                                        <th class="text-white">State</th>
                                        <th class="text-white text-end">Action</th>
                                        <th class="text-white text-center" style="width:110px;">Special Guest</th>
                                         <th class="text-white text-center" style="width:110px;">Sevasamithi</th>
                                        <th class="text-white text-center" style="width:60px;">Show</th>
                                     
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($devotees as $key => $devotee) 
                                    <tr id="row-{{ $devotee->id }}"
                                        style="{{ $devotee->is_display ? 'background:#f0fdf4;' : '' }}">
                                        <td>{{ $devotees->firstItem() + $key }}</td>

                                        <td>
                                            @if(!empty($devotee->photo) && file_exists(public_path($devotee->photo)))
                                                <img src="{{ asset($devotee->photo) }}" width="70" class="rounded">
                                            @else
                                                <img src="{{ asset('no_image.jpg') }}" width="70" class="rounded">
                                            @endif
                                        </td>

                                        <td>{{ $devotee->unique_number }}</td>
                                        <td>{{ $devotee->name }}</td>
                                        <td>{{ $devotee->devoteeType->name ?? '-' }}</td>
                                        <td>
                                            {{ $devotee->attending_for_label }}
                                            @if(!empty($devotee->registration_mode))
                                                <span class="badge {{ $devotee->registration_mode === 'Online' ? 'bg-info' : 'bg-secondary' }}">
                                                    {{ $devotee->registration_mode }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $devotee->mobile }}</td>
                         <td>
            {{ $devotee->address->state ?? 'N/A' }}
        </td>

                                        <td class="text-end">
                                            <div class="dropdown d-inline-block">
                                                <a class="dropdown-toggle arrow-none btn btn-outline-dark"
                                                   data-bs-toggle="dropdown" href="#" role="button">
                                                    Action <i class="las la-cog font-15 text-muted"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item"
                                                       href="{{ route('registrations.show', $devotee->id) }}">
                                                        View Details
                                                    </a>
                                                    <a class="dropdown-item"
                                                       href="{{ route('registrations.edit', $devotee->id) }}">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('registrations.destroy', $devotee->id) }}" 
          method="POST"
          onsubmit="return confirm('Are you sure you want to delete this devotee?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm">
            Delete
        </button>
    </form>
                                                    <div class="dropdown-divider mb-0"></div>
                                                </div>
                                            </div>
                                        </td>
        
 {{-- ? NEW: Special Guest toggle --}}
                                        <td class="text-center align-middle">
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input type="checkbox"
                                                       class="special-guest-toggle"
                                                       data-id="{{ $devotee->id }}"
                                                       role="switch"
                                                       {{ $devotee->is_special_guest ? 'checked' : '' }}
                                                       style="width:38px;height:20px;cursor:pointer;">
                                            </div>
                                          <small class="special-guest-label" id="sg-label-{{ $devotee->id }}"
       style="font-size:10px; font-weight:700; color:{{ $devotee->is_special_guest ? '#c0392b' : '#999' }};">
    @if($devotee->is_special_guest)
        <svg width="10" height="10" viewBox="0 0 24 24" fill="#c0392b" style="vertical-align:-1px; margin-right:2px;">
            <path d="M12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7-6.2-3.8-6.2 3.8 1.6-7L2 9.2l7.1-.6z"/>
        </svg>
        Special
    @else
        ?
    @endif
</small>
                                        </td>
                                                       
                                                       
                                                        {{-- ? NEW: Sevasamithi toggle --}}
<td class="text-center align-middle">
    <div class="form-check form-switch d-flex justify-content-center">
        <input type="checkbox"
               class="sevasamithi-toggle"
               data-id="{{ $devotee->id }}"
               role="switch"
               {{ $devotee->is_sevasamithi ? 'checked' : '' }}
               style="width:38px;height:20px;cursor:pointer;">
    </div>
    <small class="sevasamithi-label" id="sv-label-{{ $devotee->id }}"
           style="font-size:10px; font-weight:700; color:{{ $devotee->is_sevasamithi ? '#1a7a3c' : '#999' }};">
        {{ $devotee->is_sevasamithi ? '? Seva' : '?' }}
    </small>
</td>
                                        {{-- Display checkbox --}}
                                        <td class="text-center align-middle">
                                            <input type="checkbox"
                                                   class="display-check"
                                                   data-id="{{ $devotee->id }}"
                                                   data-name="{{ $devotee->name }}"
                                                   {{ $devotee->is_display ? 'checked' : '' }}
                                                   style="width:20px;height:20px;cursor:pointer;accent-color:#6c63ff;">
                                            <div class="order-badge mt-1" id="badge-{{ $devotee->id }}"
                                                 style="display:{{ $devotee->is_display ? 'block' : 'none' }};
                                                        background:#6c63ff;color:#fff;border-radius:50%;
                                                        width:22px;height:22px;line-height:22px;
                                                        font-size:11px;font-weight:700;
                                                        margin:2px auto 0;text-align:center;">
                                                {{ $devotee->is_display ? $devotee->display_order : '' }}
                                            </div>
                                        </td>

                                       
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="11" class="text-center">
                                            <div class="card">
                                                <div class="card-body">
                                                    <img class="img-responsive center-block"
                                                         src="{{ asset('assets/admin/images/noresult.png') }}" alt="">
                                                    <br> No Devotee Registrations Found!
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-2">
        {{ $devotees->appends(request()->all())->links('admin.layouts.pagination') }}
    </div>
</div>

<script>
const STORAGE_KEY = 'devotee_display_order';
let tickOrder = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');

(function init() {
    // Merge: add any server-checked IDs on this page that aren't already tracked
    const preChecked = [];
    document.querySelectorAll('.display-check:checked').forEach(cb => {
        const badge = document.getElementById('badge-' + cb.dataset.id);
        const order = badge ? parseInt(badge.textContent) || 999 : 999;
        preChecked.push({ id: cb.dataset.id, order });
    });
    preChecked.sort((a, b) => a.order - b.order);

    preChecked.forEach(item => {
        if (!tickOrder.includes(item.id)) {
            tickOrder.push(item.id);
        }
    });

    // Sync checkbox states on this page to match tickOrder
    document.querySelectorAll('.display-check').forEach(cb => {
        const id    = cb.dataset.id;
        const badge = document.getElementById('badge-' + id);
        const row   = document.getElementById('row-' + id);

        if (tickOrder.includes(id)) {
            cb.checked           = true;
            row.style.background = '#f0fdf4';
            badge.style.display  = 'block';
        } else {
            cb.checked           = false;
            row.style.background = '';
            badge.style.display  = 'none';
        }
    });

    saveToStorage();
    refreshBadges();
    updateCount();
})();

document.querySelectorAll('.display-check').forEach(cb => {
    cb.addEventListener('change', function () {
        const id    = this.dataset.id;
        const row   = document.getElementById('row-' + id);
        const badge = document.getElementById('badge-' + id);

        if (this.checked) {
            if (!tickOrder.includes(id)) tickOrder.push(id);
            row.style.background = '#f0fdf4';
            badge.style.display  = 'block';
        } else {
            tickOrder            = tickOrder.filter(x => x !== id);
            row.style.background = '';
            badge.style.display  = 'none';
        }

        saveToStorage();
        refreshBadges();
        updateCount();
    });
});

function refreshBadges() {
    document.querySelectorAll('.order-badge').forEach(b => b.textContent = '');
    tickOrder.forEach((id, i) => {
        const badge = document.getElementById('badge-' + id);
        if (badge) badge.textContent = i + 1;
    });
    updateCount();
}

function updateCount() {
    document.getElementById('tickCount').textContent = tickOrder.length + ' selected';
}

function saveToStorage() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(tickOrder));
}

// Before submit ? send full cross-page order to server
document.getElementById('displayForm').addEventListener('submit', function () {
    const container = document.getElementById('orderedInputs');
    container.innerHTML = '';
    tickOrder.forEach(id => {
        const inp  = document.createElement('input');
        inp.type   = 'hidden';
        inp.name   = 'ordered_ids[]';
        inp.value  = id;
        container.appendChild(inp);
    });

    // Clear localStorage after successful save
    localStorage.removeItem(STORAGE_KEY);
});

// ? Special Guest toggle (instant AJAX save, independent of Display Selection form)
document.querySelectorAll('.special-guest-toggle').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const id       = this.dataset.id;
        const checkbox = this;
        const label    = document.getElementById('sg-label-' + id);
        const wasChecked = checkbox.checked;

        checkbox.disabled = true; // prevent double-clicks while saving

        const url = "{{ route('registrations.toggleSpecialGuest', ':id') }}".replace(':id', id);

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                if (data.is_special_guest) {
                    label.textContent = '? Special';
                    label.style.color = '#c0392b';
                } else {
                    label.textContent = '?';
                    label.style.color = '#999';
                }
            } else {
                alert('Failed to update Special Guest status');
                checkbox.checked = !wasChecked; // revert on failure
            }
        })
        .catch(err => {
            console.error('Special guest toggle error:', err);
            alert('Something went wrong. Please try again.');
            checkbox.checked = !wasChecked; // revert on failure
        })
        .finally(() => {
            checkbox.disabled = false;
        });
    });
});
</script>



<script>
    // ? Sevasamithi toggle (instant AJAX save, independent of Display Selection form)
document.querySelectorAll('.sevasamithi-toggle').forEach(toggle => {
    toggle.addEventListener('change', function () {
        const id         = this.dataset.id;
        const checkbox   = this;
        const label      = document.getElementById('sv-label-' + id);
        const wasChecked = checkbox.checked;

        checkbox.disabled = true;

        const url = "{{ route('registrations.toggleSevasamithi', ':id') }}".replace(':id', id);

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                if (data.is_sevasamithi) {
                    label.textContent = '? Seva';
                    label.style.color = '#1a7a3c';
                } else {
                    label.textContent = '?';
                    label.style.color = '#999';
                }
            } else {
                alert('Failed to update Sevasamithi status');
                checkbox.checked = !wasChecked;
            }
        })
        .catch(err => {
            console.error('Sevasamithi toggle error:', err);
            alert('Something went wrong. Please try again.');
            checkbox.checked = !wasChecked;
        })
        .finally(() => {
            checkbox.disabled = false;
        });
    });
});
</script>
@endsection