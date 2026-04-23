<?php 
    include('sidebar.php');
?>
                <div class="col-10">
                    <div class="content-right">
                        <div class="top">
                            <h3>Add Logo News</h3>
                        </div>
                        <div class="bottom">
                            <figure>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>LOGO</label>
                                        <input type="file" class="form-control" name="logo_file">
                                    </div>
                                    <div class="form-group">
                                        <label>Location</label>
                                        <select class="form-select" name="logo_location" >
                                            <option value=""></option>
                                            <option value="Header">Header</option>
                                            <option value="Footer">Footer</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <button type=" button" class="btn btn-primary" name="accept_add_logo" >Add</button>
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
