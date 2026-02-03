<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HanapBuhay Admin System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --hb-blue: #1e3a8a;
            --hb-yellow: #facc15;
        }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-width: 250px; max-width: 250px; background-color: var(--hb-blue); min-height: 100vh; color: white; }
        .nav-link { color: rgba(255,255,255,0.8); transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: var(--hb-yellow); background: rgba(255,255,255,0.1); }
        .stat-card { border-left: 5px solid var(--hb-blue); transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .btn-yellow { background-color: var(--hb-yellow); color: var(--hb-blue); font-weight: bold; }
    </style>
</head>
<body>

<div class="d-flex">
    <nav class="sidebar p-3 shadow">
        <h3 class="text-center fw-bold mb-4">Hanap<span class="text-warning">Buhay</span></h3>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="#dashboard" class="nav-link active py-3" data-bs-toggle="tab"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
            </li>
            <li>
                <a href="#management" class="nav-link py-3" data-bs-toggle="tab"><i class="fas fa-tasks me-2"></i> Job Management</a>
            </li>
            <li>
                <a href="#settings" class="nav-link py-3" data-bs-toggle="tab"><i class="fas fa-user-cog me-2"></i> Admin Settings</a>
            </li>
        </ul>
        <hr>
        <button class="btn btn-outline-light w-100"><i class="fas fa-sign-out-alt"></i> Logout</button>
    </nav>

    <div class="flex-grow-1 p-4">
        <div class="tab-content">
            
            <div class="tab-pane fade show active" id="dashboard">
                <h2 class="mb-4 fw-bold text-dark">Admin Dashboard Overview</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card stat-card shadow-sm p-3">
                            <div class="text-muted small fw-bold">TOTAL AVAILABLE JOBS</div>
                            <div class="h2 fw-bold">1,200+</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card shadow-sm p-3 border-success">
                            <div class="text-muted small fw-bold text-success">YOUTH EMPLOYED</div>
                            <div class="h2 fw-bold">5,000+</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card shadow-sm p-3 border-warning">
                            <div class="text-muted small fw-bold text-warning">SUCCESS RATE</div>
                            <div class="h2 fw-bold">89%</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="management">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Job Listings Management</h2>
                    <button class="btn btn-yellow shadow-sm"><i class="fas fa-plus"></i> Add New Opportunity</button>
                </div>
                <div class="card shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Job ID</th>
                                    <th>Position</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#HB-901</td>
                                    <td class="fw-bold">Web Developer</td>
                                    <td>TechPinoy Inc.</td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-info text-white"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></button>
                                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="settings">
                <h2 class="fw-bold mb-4">Admin Profile & Settings</h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-sm p-4">
                            <h5 class="fw-bold mb-3 border-bottom pb-2">Profile Information</h5>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Admin Full Name</label>
                                <input type="text" class="form-control" value="Juan Dela Cruz">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted">Work Email</label>
                                <input type="email" class="form-control" value="admin@hanapbuhay.ph">
                            </div>
                            <button class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow-sm p-4">
                            <h5 class="fw-bold mb-3 border-bottom pb-2 text-danger">Security</h5>
                            <div class="mb-3">
                                <label class="form-label small text-muted">New Password</label>
                                <input type="password" class="form-control" placeholder="••••••••">
                            </div>
                            <button class="btn btn-outline-danger">Change Password</button>
                        </div>
                    </div>
                </div>
            </div>

        </div> </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>