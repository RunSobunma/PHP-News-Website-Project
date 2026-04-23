<?php 
    include('sidebar.php');
    $update_id  = $_GET['id'];
    $sql_select = " SELECT * FROM `dbreview` WHERE `id` = '$update_id' ";
    $result     = $connection -> query($sql_select);
    $row = mysqli_fetch_assoc($result);
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>Update Review</h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" >
                                    <div class="form-group">
                                        <label>Content</label>
                                        <input type="hidden" name="update_id" value="<?php echo $update_id ?>" id="">
                                        <textarea class="form-control" name="content" ><?php echo $row['content']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <button type=" button" class="btn btn-primary" name="accept_update_review" >update</button>
                                        <button type="button" class="btn btn-danger"><a class=" text-white" href="view-post-review.php">cancel</a></button>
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
