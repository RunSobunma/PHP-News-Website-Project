<?php 
    include('sidebar.php');
    $id = $_GET['id'];
    $sql = "SELECT * FROM `dbnews` WHERE `id` = '$id' ";
    $result = $connection -> query($sql);
    $row = mysqli_fetch_assoc($result);
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>update News</h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="up_id" value="<?php echo $id ?>" id="">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" value="<?php echo $row['title']; ?> ">
                                    </div>
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select class="form-select" name="category">
                                            <option value="Sport" <?php if($row['category'] == 'Sport') echo 'selected' ?> >Sport</option>
                                            <option value="Entertainment" <?php if($row['category'] == 'Entertainment') echo 'selected' ?>>Entertainment</option>
                                            <option value="Social"  <?php if($row['category'] == 'Social') echo 'selected' ?>>Social</option>
                                        </select>
                                     </div>
                                    <div class="form-group">
                                        <label>Type</label>
                                        <select class="form-select" name="type">
                                            <option value="National" <?php if($row['type'] == 'National' ) echo 'selected' ?> >National</option>
                                            <option value="International" <?php if($row['type'] == 'International' ) echo 'selected' ?> >International</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>banner</label>
                                        <input type="hidden" name="old_banner" value="<?php echo $row['banner']; ?>" id="">
                                        <input type="file" class="form-control" name="banner">
                                    </div>
                                    <div class="form-group">
                                        <label>thumbnail</label>
                                        <input type="hidden" name="old_thumbnail" value="<?php echo $row['thumbnail']; ?>" id="">
                                        <input type="file" class="form-control" name="thumbnail">
                                    </div>
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" name="description" ><?php echo $row['description']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary" name="accept_update_news">update</button>
                                        <button type="submit" class="btn btn-danger"> <a class=" text-white" href="view-post-news.php?initial=0">cancel</a></button>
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