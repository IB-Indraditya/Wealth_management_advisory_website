<?php
session_start();
$conn = new mysqli("localhost", "root", "", "apricussite");

// Check login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'incl/header.php';
include 'incl/nav.php';

// Fetch admin details
$username = $_SESSION['admin'];
// $result = $conn->query("SELECT * FROM admins WHERE username='$username'");
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
// $admin = $result->fetch_assoc();

$admin = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="dashboard d-flex">
    
    <!-- Sidebar -->
    <aside class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">
        <p class="mt-2">&nbsp</p>
        <h2 class="my-5 mb-3">Dashboard</h2>
        <!-- <h4 class="text-center mb-4">Trading Panel</h4> -->
        <ul class="nav flex-column">
            <li class="nav-item"><a href="#" class="nav-link text-white active" data-target="admin">Admin Profile</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white" data-target="instruments">Trading Instruments</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white" data-target="trades">Manage Trades</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white" data-target="market">Market Updates</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white" data-target="clients">Client Queries</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-white" data-target="consult">Consultation request</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link text-danger">Logout</a></li>
        </ul>
    </aside>

    <!-- Content -->
    <main class="p-4 flex-fill">
        <h3 class="mt-5 text-primary">Hello <?php echo $admin['username']; ?>...</h3>
        <!-- Admin Profile -->
        <!-- <div id="admin" class="content-section active">
            <h3>Admin Profile</h3>
            <p><strong>Username:</strong> <?php echo $admin['username']; ?></p>
            <p><strong>Email:</strong> <?php echo $admin['email']; ?></p>
        </div> -->
        <div id="admin" class="content-section active">
            <h3 class="mb-4">Admin Profile</h3>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // ================= UPDATE USERNAME =================
            if (isset($_POST['update_username'])) {

                $new_username = trim($_POST['username']);

                // Check if username already exists
                $check = $conn->prepare("SELECT id FROM admins WHERE username = ?");
                $check->bind_param("s", $new_username);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    echo "<div class='alert alert-danger'>Username already taken.</div>";
                } else {

                    $stmt = $conn->prepare("UPDATE admins SET username = ? WHERE username = ?");
                    $stmt->bind_param("ss", $new_username, $username);

                    if ($stmt->execute()) {

                        // Update session username
                        $_SESSION['admin'] = $new_username;
                        $username = $new_username;

                        echo "<div class='alert alert-success'>Username updated successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Username update failed.</div>";
                    }
                }
            }

            // ================= UPDATE EMAIL =================
            if (isset($_POST['update_email'])) {

                $new_email = $_POST['email'];

                $stmt = $conn->prepare("UPDATE admins SET email = ? WHERE username = ?");
                $stmt->bind_param("ss", $new_email, $username);

                if ($stmt->execute()) {
                    echo "<div class='alert alert-success'>Email updated successfully.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Email update failed.</div>";
                }
            }

            // ================= UPDATE PASSWORD =================
            if (isset($_POST['update_password'])) {

                $new_password = $_POST['password'];

                if (!empty($new_password)) {

                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
                    $stmt->bind_param("ss", $hashed_password, $username);

                    if ($stmt->execute()) {
                        echo "<div class='alert alert-success'>Password updated successfully.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Password update failed.</div>";
                    }
                } else {
                    echo "<div class='alert alert-warning'>Password cannot be empty.</div>";
                }
            }

            // Refresh admin data
            $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
        }
        ?>

        <div class="card p-4 shadow-sm" style="max-width:500px;">

            <!-- ================= USERNAME UPDATE ================= -->
            <form method="POST" class="mb-4">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="<?php echo $admin['username']; ?>" required>
                </div>

                <div class="text-end">
                    <button type="submit" name="update_username"
                            class="btn btn-dark">
                        Update Username
                    </button>
                </div>
            </form>

            <hr>

            <!-- ================= EMAIL UPDATE ================= -->
            <form method="POST" class="mb-4">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo $admin['email']; ?>" required>
                </div>

                <div class="text-end">
                    <button type="submit" name="update_email"
                            class="btn btn-success">
                        Update Email
                    </button>
                </div>
            </form>

            <hr>

            <!-- ================= PASSWORD UPDATE ================= -->
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password"
                        class="form-control"
                        placeholder="Enter new password">
                </div>

                <div class="text-end">
                    <button type="submit" name="update_password"
                            class="btn btn-primary">
                        Change Password
                    </button>
                </div>
            </form>

        </div>
        </div>



        <!-- Trading Instruments -->
        <div id="instruments" class="content-section" style="display:none;">
            <h3>Add Trading Instrument</h3>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_instrument'])) {
                $name = $_POST['instrument_name'];
                $type = $_POST['instrument_type'];
                $price = $_POST['current_price'];

                $stmt = $conn->prepare("INSERT INTO instruments (name, type, price) VALUES (?, ?, ?)");
                $stmt->bind_param("ssd", $name, $type, $price);
                $stmt->execute();
                echo "<div class='alert alert-success'>Instrument Added</div>";
            }

            $instruments = $conn->query("SELECT * FROM instruments ORDER BY id DESC");
            ?>

            <form method="post" class="mb-4">
                <input type="text" name="instrument_name" class="form-control mb-2" placeholder="Instrument Name" required>
                <input type="text" name="instrument_type" class="form-control mb-2" placeholder="Type (Stock/Commodity/Forex)" required>
                <input type="number" step="0.01" name="current_price" class="form-control mb-2" placeholder="Current Price" required>
                <button type="submit" name="add_instrument" class="btn btn-primary">Add Instrument</button>
            </form>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $instruments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td>₹ <?php echo $row['price']; ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Manage Trades -->
        <div id="trades" class="content-section" style="display:none;">
            <h3 class="mb-4">Trade Records</h3>

        <?php
        /* ================= ADD TRADE ================= */
        if (isset($_POST['add_trade'])) {

            $client = $_POST['client_name'];
            $instrument = $_POST['instrument'];
            $quantity = $_POST['quantity'];
            $trade_type = $_POST['trade_type'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("INSERT INTO trades (client_name, instrument, quantity, trade_type, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $client, $instrument, $quantity, $trade_type, $status);
            $stmt->execute();

            echo "<div class='alert alert-success'>Trade Added Successfully</div>";
        }

        /* ================= DELETE TRADE ================= */
        if (isset($_GET['delete'])) {
            $id = $_GET['delete'];

            $stmt = $conn->prepare("DELETE FROM trades WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute();

            echo "<div class='alert alert-danger'>Trade Deleted</div>";
        }

        /* ================= UPDATE TRADE ================= */
        if (isset($_POST['update_trade'])) {

            $id = $_POST['trade_id'];
            $client = $_POST['client_name'];
            $instrument = $_POST['instrument'];
            $quantity = $_POST['quantity'];
            $trade_type = $_POST['trade_type'];
            $status = $_POST['status'];

            $stmt = $conn->prepare("UPDATE trades SET client_name=?, instrument=?, quantity=?, trade_type=?, status=? WHERE id=?");
            $stmt->bind_param("ssissi", $client, $instrument, $quantity, $trade_type, $status, $id);
            $stmt->execute();

            echo "<div class='alert alert-info'>Trade Updated Successfully</div>";
        }
        ?>

        <!-- ================= ADD TRADE FORM ================= -->
        <div class="card p-3 mb-4 shadow-sm">
            <h5>Add New Trade</h5>
            <form method="POST">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" name="client_name" class="form-control" placeholder="Client Name" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="instrument" class="form-control" placeholder="Instrument" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="col-md-2">
                        <select name="trade_type" class="form-control">
                            <option>Buy</option>
                            <option>Sell</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-control">
                            <option>Pending</option>
                            <option>Executed</option>
                            <option>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" name="add_trade" class="btn btn-success w-100">Add</button>
                    </div>
                </div>
            </form>
        </div>

        <?php
        $trades = $conn->query("SELECT * FROM trades ORDER BY id DESC");
        ?>

        <!-- ================= TRADE TABLE ================= -->
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Instrument</th>
                    <th>Qty</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($trade = $trades->fetch_assoc()): ?>
                <tr>
                    <form method="POST">
                        <td><?php echo $trade['id']; ?>
                            <input type="hidden" name="trade_id" value="<?php echo $trade['id']; ?>">
                        </td>
                        <td><input type="text" name="client_name" value="<?php echo $trade['client_name']; ?>" class="form-control"></td>
                        <td><input type="text" name="instrument" value="<?php echo $trade['instrument']; ?>" class="form-control"></td>
                        <td><input type="number" name="quantity" value="<?php echo $trade['quantity']; ?>" class="form-control"></td>
                        <td>
                            <select name="trade_type" class="form-control">
                                <option <?php if($trade['trade_type']=="Buy") echo "selected"; ?>>Buy</option>
                                <option <?php if($trade['trade_type']=="Sell") echo "selected"; ?>>Sell</option>
                            </select>
                        </td>
                        <td>
                            <select name="status" class="form-control">
                                <option <?php if($trade['status']=="Pending") echo "selected"; ?>>Pending</option>
                                <option <?php if($trade['status']=="Executed") echo "selected"; ?>>Executed</option>
                                <option <?php if($trade['status']=="Cancelled") echo "selected"; ?>>Cancelled</option>
                            </select>
                        </td>
                        <td>
                            <button type="submit" name="update_trade" class="btn btn-sm btn-primary">Update</button>
                            <a href="?delete=<?php echo $trade['id']; ?>" 
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this trade?')">
                            Delete
                            </a>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        </div>


        <!-- Market Updates -->
        <div id="market" class="content-section" style="display:none;">
            <h3>Post Market Update</h3>
            <textarea class="form-control mb-2" rows="4" placeholder="Write market update..."></textarea>
            <button class="btn btn-warning">Publish Update</button>
        </div>

        <!-- Client Queries -->
        <div id="clients" class="content-section" style="display:none;">
            <h3>Client Support Queries</h3>
            <p>View and respond to client trading inquiries here.</p>
        </div>
        <div id="consult" class="content-section" style="display:none;">
            <h3 class="mb-4">Consultation Requests</h3>

            <?php
            // Update Status
            if (isset($_POST['update_status'])) {
                $id = $_POST['id'];
                $status = $_POST['status'];

                $stmt = $conn->prepare("UPDATE contact_us SET status = ? WHERE id = ?");
                $stmt->bind_param("si", $status, $id);
                $stmt->execute();
            }

            // Delete
            if (isset($_POST['delete_request'])) {
                $id = $_POST['id'];

                $stmt = $conn->prepare("DELETE FROM contact_us WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
            }

            $leads = $conn->query("SELECT * FROM contact_us ORDER BY created_at DESC");
            ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php while($row = $leads->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                    <td>
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <select name="status" class="form-select form-select-sm me-2">
                                <option <?php if($row['status']=="New") echo "selected"; ?>>New</option>
                                <option <?php if($row['status']=="Contacted") echo "selected"; ?>>Contacted</option>
                                <option <?php if($row['status']=="Closed") echo "selected"; ?>>Closed</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-sm btn-success">
                                Update
                            </button>
                        </form>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <button type="submit" name="delete_request" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this request?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>

                </tbody>
            </table>
        </div>


    </main>
</div>

<script>
const links = document.querySelectorAll('[data-target]');
const sections = document.querySelectorAll('.content-section');

links.forEach(link => {
    link.addEventListener('click', function(e){
        e.preventDefault();
        sections.forEach(sec => sec.style.display = 'none');
        document.getElementById(this.dataset.target).style.display = 'block';
    });
});
</script>

</body>
</html>

<?php include 'incl/footer.php'; ?>
