<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>
<?php 
if(isset($_GET['action']) && isset($_GET['emp'])) {
    if($_GET['action'] === 'delete') {
        $id = $_GET['emp'];
        
        $sql = "DELETE FROM `users` WHERE `users`.`id` = $id";
        $result = mysqli_query(db(), $sql);

        if($result) {
            alert("Employee deleted successfully");
            redirect("manageEmployees.php");
        } else {
            alert("Failed to delete employee");
            redirect("manageEmployees.php");
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(isset($_POST['update_position'])) {
        $id = $_POST['id'];
        $position = $_POST['position'];
        
        $sql = "UPDATE `users` SET `position` = '$position' WHERE `users`.`id` = $id";
        $result = mysqli_query(db(), $sql);

        if($result) {
            alert("Employee position updated successfully");
            redirect("manageEmployees.php");
        } else {
            alert("Failed to update employee position");
            redirect("manageEmployees.php");
        }
    } elseif(isset($_POST['update_salary'])) {
        $id = $_POST['id'];
        $salary = $_POST['salary'];
        
        $sql = "UPDATE `users` SET `salary` = '$salary' WHERE `users`.`id` = $id";
        $result = mysqli_query(db(), $sql);

        if($result) {
            alert("Employee salary updated successfully");
            redirect("manageEmployees.php");
        } else {
            alert("Failed to update employee salary");
            redirect("manageEmployees.php");
        }
    }
}

?>

<div class="container mx-auto">
    <center><h1>Manage Employees</h1></center>
    <a href="reports/Usersreports.php">
        <button type="submit" name="generate_report" class="btn btn-primary">Generate Employee Report</button>
        </a>
        <br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Position</th>
                <th scope="col">Salary</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 0;
            foreach(fetchEmployees() as $employee) {
                $i++;
            ?>
            <tr>
                <th scope="row"><?=$i;?></th>
                <td><?=$employee['name'];?></td>
                <td><?=$employee['email'];?></td>
                <td><?=$employee['position'];?></td>
                <td>Rs.<?=$employee['salary'];?>.00</td>
                <td>
                    <a href="manageEmployees.php?action=delete&emp=<?=$employee['id'];?>" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updatePositionModal<?=$employee['id'];?>"><i class="fa fa-pencil" aria-hidden="true"></i> Update Position</button>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateSalaryModal<?=$employee['id'];?>"><i class="fa fa-pencil" aria-hidden="true"></i> Update Salary</button>
                </td>
            </tr>

            <div class="modal fade" id="updatePositionModal<?=$employee['id'];?>" tabindex="-1" role="dialog" aria-labelledby="updatePositionModalLabel<?=$employee['id'];?>" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updatePositionModalLabel<?=$employee['id'];?>">Update Position</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="post" action="manageEmployees.php">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?=$employee['id'];?>">
                                <div class="form-group">
                                    <label for="position">Position</label>
                                    <select class="form-control" id="position" name="position">
                                        <option value="user" <?=($employee['position'] == 'user') ? 'selected' : '';?>>User</option>
                                        <option value="manager" <?=($employee['position'] == 'manager') ? 'selected' : '';?>>Manager</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" name="update_position">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="updateSalaryModal<?=$employee['id'];?>" tabindex="-1" role="dialog" aria-labelledby="updateSalaryModalLabel<?=$employee['id'];?>" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateSalaryModalLabel<?=$employee['id'];?>">Update Salary</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="post" action="manageEmployees.php">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?=$employee['id'];?>">
                                <div class="form-group">
                                    <label for="salary">Salary</label>
                                    <input type="text" class="form-control" id="salary" name="salary" value="<?=$employee['salary'];?>">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" name="update_salary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php } ?>
        </tbody>
    </table>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2024 Glowing Beauty</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
