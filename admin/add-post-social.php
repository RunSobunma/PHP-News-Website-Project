<?php 
    include('sidebar.php');
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>Add Social </h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="social_name">
                                    </div>
                                    <div class="form-group">
                                        <label>URL</label>
                                        <input type="text" class="form-control" name="social_url">
                                    </div>
                                    <div class="form-group">
                                        <label>Social thumbnail</label>
                                        <input type="file" class="form-control" name="social_file">
                                    </div>
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select class="form-select" name="social_location" >
                                            <option value=""></option>
                                            <option value="Header">Header</option>
                                            <option value="Footer">Footer</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button type=" button" class="btn btn-primary" name="accept_add_social" >Add</button>
                                        <button type="button" class="btn btn-danger">Cancle</button>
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
