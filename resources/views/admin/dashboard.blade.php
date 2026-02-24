<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f7fafc;padding:20px}
    .container{max-width:1200px;margin:0 auto}
    .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06);margin-bottom:16px}
    .btn{padding:8px 12px;border-radius:6px;border:none;cursor:pointer}
    .btn-primary{background:#2563eb;color:#fff}
    .btn-danger{background:#ef4444;color:#fff}
    .small{font-size:0.85rem;color:#6b7280}
    .form-row{display:flex;gap:8px;margin-bottom:8px}
    input,select,textarea{padding:8px;border:1px solid #e5e7eb;border-radius:6px;width:100%}
    .nav-tabs{display:flex;gap:10px;flex-wrap:wrap;margin:16px 0}
    .tab-btn{padding:10px 14px;border-radius:8px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;font-weight:600;color:#374151;box-shadow:0 2px 6px rgba(0,0,0,0.05)}
    .tab-btn.active{background:#2563eb;color:#fff;border-color:#2563eb}
    .panel{display:none}
    .panel.active{display:block}
  </style>
</head>
<body>
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
      <h1 style="margin:0">Admin Dashboard</h1>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
      </form>
    </div>

    @if(session('success'))
      <div style="padding:10px;background:#ecfdf5;border:1px solid #bbf7d0;border-radius:6px;margin-bottom:12px;color:#065f46">{{ session('success') }}</div>
    @endif

    <div class="nav-tabs">
      <button class="tab-btn active" data-target="flights">Flights & Passengers</button>
      <button class="tab-btn" data-target="create-flight">Create Flight</button>
      <button class="tab-btn" data-target="users">Manage Users</button>
      <button class="tab-btn" data-target="airplanes">Manage Airplanes</button>
    </div>

    <div class="panel active" id="panel-flights">
      <div class="card">
        <h2>Flights & Passengers</h2>
        @foreach($flights as $flight)
          <div style="border-bottom:1px solid #f3f4f6;padding:10px 0">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div>
                <div style="font-weight:700">{{ $flight->flight_number }} — {{ $flight->origin }} → {{ $flight->destination }}</div>
                <div class="small">Departure: {{ $flight->departure_time->format('M d, Y h:i A') }} — Status: <strong>{{ $flight->status }}</strong></div>
              </div>
              <div>
                <form method="POST" action="{{ route('admin.flight.updateStatus', $flight->id) }}" style="display:inline-block">
                  @csrf
                  <select name="status">
                    <option value="scheduled" {{ $flight->status=='scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="delayed" {{ $flight->status=='delayed' ? 'selected' : '' }}>Delayed</option>
                    <option value="canceled" {{ in_array($flight->status,['canceled','cancelled']) ? 'selected' : '' }}>Canceled</option>
                    <option value="departed" {{ $flight->status=='departed' ? 'selected' : '' }}>Departed</option>
                    <option value="arrived" {{ $flight->status=='arrived' ? 'selected' : '' }}>Arrived</option>
                  </select>
                  <button class="btn btn-primary" type="submit">Update</button>
                </form>
                <button class="btn" onclick="toggleFlightEdit({{ $flight->id }})" style="margin-left:6px">Edit</button>
                <form method="POST" action="{{ route('admin.flight.delete', $flight->id) }}" style="display:inline-block;margin-left:6px">
                  @csrf
                  <button class="btn btn-danger" type="submit" onclick="return confirm('Delete this flight? This will cancel bookings and notify users.')">Delete</button>
                </form>
              </div>
            </div>

            <!-- Flight edit form (hidden) -->
            <div id="edit-flight-form-{{ $flight->id }}" style="display:none;margin-top:8px;padding-left:8px;border-left:3px solid #eef2ff">
              <form method="POST" action="{{ route('admin.flight.update', $flight->id) }}">
                @csrf
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px">
                  <div style="flex:1;min-width:160px"><input name="flight_number" value="{{ $flight->flight_number }}" required></div>
                  <div style="flex:1;min-width:160px">
                    <select name="airplane_id" required>
                      @foreach(App\Models\airplane::all() as $a)
                        <option value="{{ $a->id }}" {{ $flight->airplane_id == $a->id ? 'selected' : '' }}>{{ $a->model }} ({{ $a->tail_number }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div style="flex:1;min-width:140px"><input name="origin" value="{{ $flight->origin }}" required></div>
                  <div style="flex:1;min-width:140px"><input name="destination" value="{{ $flight->destination }}" required></div>
                  <div style="flex:1;min-width:220px"><input name="departure_time" type="datetime-local" value="{{ $flight->departure_time->format('Y-m-d\\TH:i') }}" required></div>
                  <div style="flex:1;min-width:220px"><input name="arrival_time" type="datetime-local" value="{{ $flight->arrival_time->format('Y-m-d\\TH:i') }}" required></div>
                  <div style="flex:1;min-width:120px"><input name="base_price" type="number" step="0.01" value="{{ $flight->base_price }}" required></div>
                </div>
                <div style="display:flex;gap:8px">
                  <button class="btn btn-primary" type="submit">Save Flight</button>
                  <button type="button" class="btn" onclick="toggleFlightEdit({{ $flight->id }})" style="background:#95a5a6;color:#fff">Cancel</button>
                </div>
              </form>
            </div>
            </div>

            <div style="margin-top:8px;padding-left:8px">
              @foreach($flight->bookings as $booking)
                @foreach($booking->passengers as $p)
                  <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px dashed #f3f4f6">
                    <div>
                      <div style="font-weight:600">{{ $p->name }} <span class="small">({{ $p->passport_number }})</span></div>
                      <div class="small">Seat: {{ $p->seat_label ?? '—' }} — Status: {{ $p->status ?? 'approved' }}</div>
                    </div>
                    <div>
                      <form method="POST" action="{{ route('admin.passenger.updateStatus', $p->id) }}">
                        @csrf
                        <select name="status">
                          <option value="approved" {{ ($p->status ?? 'approved')=='approved' ? 'selected' : '' }}>Approve</option>
                          <option value="disapproved" {{ ($p->status ?? '')=='disapproved' ? 'selected' : '' }}>Disapprove</option>
                        </select>
                        <button class="btn" type="submit">Apply</button>
                      </form>
                    </div>
                  </div>
                @endforeach
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="panel" id="panel-create-flight">
      <div class="card">
        <h3>Create Flight</h3>
        <form method="POST" action="{{ route('admin.flight.create') }}">
          @csrf
          <div class="form-row"><input name="flight_number" placeholder="Flight #" required></div>
          <div class="form-row"><select name="airplane_id" required>
            <option value="">-- Select Airplane --</option>
            @foreach(App\Models\airplane::all() as $a)
              <option value="{{ $a->id }}">{{ $a->model }} ({{ $a->tail_number }})</option>
            @endforeach
          </select></div>
          <div class="form-row"><input name="origin" placeholder="Origin" required></div>
          <div class="form-row"><input name="destination" placeholder="Destination" required></div>
          <div class="form-row"><input name="departure_time" type="datetime-local" required></div>
          <div class="form-row"><input name="arrival_time" type="datetime-local" required></div>
          <div class="form-row"><input name="base_price" type="number" step="0.01" placeholder="Base price" required></div>
          <div class="form-row"><button class="btn btn-primary" type="submit">Create Flight</button></div>
        </form>
      </div>
    </div>

    <div class="panel" id="panel-users">
      <div class="card">
        <h3>Manage Users</h3>
        <form method="POST" action="{{ route('admin.user.create') }}">
          @csrf
          <div class="form-row"><input name="name" placeholder="Name" required></div>
          <div class="form-row"><input name="email" type="email" placeholder="Email" required></div>
          <div class="form-row"><input name="password" type="password" placeholder="Password" required></div>
          <div class="form-row">
            <select name="userType">
              <option value="customer">Customer</option>
              <option value="operator">Operator</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="form-row"><button class="btn btn-primary" type="submit">Create User</button></div>
        </form>

        <hr>
        <h4>Existing Users</h4>
        @foreach($users as $u)
          <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid #f3f4f6">
            <div>
              <div style="font-weight:600">{{ $u->name }} <span class="small">({{ $u->email }})</span></div>
              <div class="small">Type: {{ $u->userType }}</div>
            </div>
            <div>
              <form method="POST" action="{{ route('admin.user.delete', $u->id) }}" onsubmit="return confirm('Delete user?')">
                @csrf
                <button class="btn btn-danger" type="submit">Delete</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="panel" id="panel-airplanes">
      <div class="card">
        <h3>Manage Airplanes</h3>
        <form method="POST" action="{{ route('admin.airplane.create') }}">
          @csrf
          <div class="form-row"><input name="model" placeholder="Airplane Model (e.g., Boeing 747)" required></div>
          <div class="form-row"><input name="tail_number" type="number" placeholder="Tail Number" required></div>
          <div style="display:flex;gap:8px;margin-bottom:8px">
            <div style="flex:1"><input name="rows" type="number" min="1" placeholder="Rows" required></div>
            <div style="flex:1"><input name="cols" type="number" min="1" placeholder="Columns" required></div>
          </div>
          <div class="form-row"><button class="btn btn-primary">Add Airplane</button></div>
        </form>

        <hr>
        <h4>Existing Airplanes</h4>
        @foreach(App\Models\airplane::all() as $a)
          <div style="padding:10px;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:10px">
            <div style="display:flex;justify-content:space-between;align-items:start">
              <div style="flex:1">
                <div style="font-weight:700;font-size:1.1rem">{{ $a->model }} <span class="small">({{ $a->tail_number }})</span></div>
                <div class="small" style="margin-top:4px">
                  @if(is_array($a->seat_map))
                    <strong>Config:</strong> {{ $a->seat_map['rows'] ?? '?' }} rows × {{ $a->seat_map['cols'] ?? '?' }} cols<br>
                    <strong>Total Seats:</strong> {{ ($a->seat_map['rows'] ?? 0) * ($a->seat_map['cols'] ?? 0) }}
                  @else
                    No seat configuration
                  @endif
                </div>
              </div>
              <div style="display:flex;gap:6px;flex-direction:column">
                <button class="btn btn-primary" onclick="toggleEditForm({{ $a->id }})">Edit</button>
                <form method="POST" action="{{ route('admin.airplane.delete', $a->id) }}" onsubmit="return confirm('Delete airplane? This will affect all associated flights.')">
                  @csrf
                  <button class="btn btn-danger" type="submit" style="width:100%">Delete</button>
                </form>
              </div>
            </div>

            <!-- Edit form (hidden by default) -->
            <div id="edit-form-{{ $a->id }}" style="display:none;margin-top:12px;padding-top:12px;border-top:1px solid #e5e7eb">
              <h5 style="margin:0 0 8px 0">Edit Airplane</h5>
              <form method="POST" action="{{ route('admin.airplane.update', $a->id) }}">
                @csrf
                <div class="form-row"><input name="model" value="{{ $a->model }}" placeholder="Airplane Model" required></div>
                <div class="form-row"><input name="tail_number" type="number" value="{{ $a->tail_number }}" placeholder="Tail Number" required></div>
                <div style="display:flex;gap:8px;margin-bottom:8px">
                  <div style="flex:1"><input name="rows" type="number" min="1" value="{{ is_array($a->seat_map) ? ($a->seat_map['rows'] ?? 10) : 10 }}" placeholder="Rows" required></div>
                  <div style="flex:1"><input name="cols" type="number" min="1" value="{{ is_array($a->seat_map) ? ($a->seat_map['cols'] ?? 6) : 6 }}" placeholder="Columns" required></div>
                </div>
                <div class="form-row">
                  <button class="btn btn-primary" type="submit">Save Changes</button>
                  <button class="btn" type="button" onclick="toggleEditForm({{ $a->id }})" style="background:#95a5a6;color:#fff;margin-left:6px">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <script>
    function toggleEditForm(id) {
      const form = document.getElementById('edit-form-' + id);
      form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
    function toggleFlightEdit(id) {
      const form = document.getElementById('edit-flight-form-' + id);
      if (!form) return;
      form.style.display = form.style.display === 'none' ? 'block' : 'none';
      // scroll into view when opening
      if (form.style.display === 'block') form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // simple tab switcher for admin sections
    const tabButtons = document.querySelectorAll('.tab-btn');
    const panels = {
      flights: document.getElementById('panel-flights'),
      'create-flight': document.getElementById('panel-create-flight'),
      users: document.getElementById('panel-users'),
      airplanes: document.getElementById('panel-airplanes'),
    };

    tabButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-target');
        // activate button
        tabButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        // show panel
        Object.keys(panels).forEach(key => {
          if (panels[key]) {
            panels[key].classList.toggle('active', key === target);
          }
        });
      });
    });
  </script>
</body>
</html>
