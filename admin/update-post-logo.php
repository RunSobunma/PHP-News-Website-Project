<?php 
    include('sidebar.php');
    $update_id  = $_GET['id'];
    $sql_select = " SELECT * FROM `dblogo` WHERE `id` = '$update_id' ";
    $result     = $connection -> query($sql_select);
    $row = mysqli_fetch_assoc($result); 
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>Update Logo News</h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <input type="hidden" name="update_id" id="" value = "<?php echo $row['id']?>">
                                        <label>LOGO</label>
                                        <input type="hidden" name="old_logo_file" value="<?php echo $row['thumbnail']; ?>" id="">
                                        <input type="file" class="form-control" name="logo_file">
                                    </div>
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select class="form-select" name="logo_location" >
                                            <option value=""></option>
                                            <option value="Header" <?php if( $row['location'] == 'Header')echo 'selected'; ?> >Header</option>
                                            <option value="Footer" <?php if( $row['location'] == 'Footer')echo 'selected'; ?> >Footer</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button type=" button" class="btn btn-primary" name="accept_update_logo" >Update</button>
                                        <button type="button" class="btn btn-danger"><a href="view-post-logo.php" class=" text-white " >Cancle</a></button>
                                    </div>
                                </form>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
