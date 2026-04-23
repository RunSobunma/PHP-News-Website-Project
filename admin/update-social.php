<?php 
    include('sidebar.php');
    $update_id  = $_GET['id'];
    $sql_select = " SELECT * FROM `dbsocial` WHERE `id` = '$update_id' ";
    $result     = $connection -> query($sql_select);
    $row = mysqli_fetch_assoc($result);
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>Update Social </h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="hidden" name="update_id" value="<?php echo $row['id'] ?>" id="">
                                        <input type="text" class="form-control" value="<?php echo $row['name']; ?>" name="social_name">
                                    </div>
                                    <div class="form-group">
                                        <label>URL</label>
                                        <input type="text" class="form-control" value="<?php echo $row['url']; ?>" name="social_url">
                                    </div>
                                    <div class="form-group">
                                        <label>Social thumbnail</label>
                                        <input type="hidden" value="<?php echo $row['thumbnail']; ?>" name="old_social_file" >
                                        <input type="file" class="form-control" name="new_social_file">
                                    </div>
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select class="form-select" name="social_location" >
                                            <option value=""></option>
                                            <option value="Header" <?php if($row['location'] == 'Header') echo 'selected'; ?> >Header</option>
                                            <option value="Footer" <?php if($row['location'] == 'Footer') echo 'selected'; ?>>Footer</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button type=" button" class="btn btn-primary" name="accept_update_social" >Update</button>
                                        <button type="button" class="btn btn-danger"><a class=" text-white" href="view-post-social.php">cancel</a></button>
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
