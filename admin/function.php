<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<?php 
include 'connection.php';
session_start();

// user (dbuser)
// register 
function Register_user(){
    if(isset($_POST['btn_register'])){
        global $connection;
        $name  = $_POST['_name'];
        $email = $_POST['_email'];
        $pass  = $_POST['_password'];
        $profile = $_FILES['_file']['name']; 
        if(!empty($name) && !empty($email) && !empty($pass) && !empty($profile)){
            $thumbnail = date('YmdHis') .'-'. $profile;
            $path = 'assets/image/'. $thumbnail ;
            move_uploaded_file($_FILES['_file']['tmp_name'] , $path);
            $pass = md5($pass);
            $sql_insert ="
                            INSERT INTO `dbuser` ( `name` , `email` , `password` , `profile` ) 
                                         VALUE   ( '$name' , '$email' , '$pass' , '$thumbnail' )  
                         "; 
            $result = $connection ->query($sql_insert);
            if($result){ 
                
                $sql_select     = "
                            SELECT * FROM `dbuser` 
                            WHERE  `name` ='name' && `email` = '$email' && `password` = '$pass'
                        ";
                $result_log = $connection -> query($sql_select);
                if($result_log){
                    $row = mysqli_fetch_assoc($result_log);
                    $loginID = $row['id'];
                    $_SESSION['id'] = $loginID;
                }
                
                echo '
                                <script>
                                    $(document).ready(function(){
                                        swal({
                                            title: "Register",
                                            text: "You are successfully to sign up ",
                                            icon: "success",
                                        }).then(function(){
                                            window.location.href = "index.php"; 
                                        })
                                    });
                                </script>
                            '; 
            }
        }
    }
}
Register_user();
//login
function Login_user(){
    if(isset($_POST['btn_login'])){
        global $connection;
        $email_And_name = $_POST['name_email'];
        $password       = $_POST['password'];
        $password       = md5($password);
        $sql_select     = "
                            SELECT * FROM `dbuser` 
                            WHERE ( `name` = '$email_And_name' OR `email` = '$email_And_name') && `password` = '$password'
                          ";
        $result = $connection -> query($sql_select);
        if($result){
            $row = mysqli_fetch_assoc($result);
            $loginID = $row['id'];
            $_SESSION['id'] = $loginID;
            header('location:index.php');
        }

    }
}
Login_user();

// logout
function Logout_user(){
    if(isset($_POST['accept_logout'])){
        session_start();
        unset($_SESSION['id']);
    }
}
Logout_user();

// add logo (dblogo)
function add_logo(){
    if(isset($_POST['accept_add_logo'])){
        $logo_image    =  $_FILES['logo_file']['name'];
        $logo_location = $_POST['logo_location'];
        if(!empty($logo_image) && !empty($logo_location)){
            global $connection;
            $thumbnail = date('YmdHis').'-'.$logo_image;
            $parth = 'assets/logo_image/' . $thumbnail ;
            move_uploaded_file($_FILES['logo_file']['tmp_name'] , $parth);
            $sql_insert = " INSERT INTO `dblogo` ( `thumbnail` , `location` ) 
                                   VALUES ( '$thumbnail' , '$logo_location' ) 
                          ";
            $result = $connection -> query($sql_insert);
            if($result){
                echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to inserted data ",
                                    icon: "success",
                                  }).then(function(){
                                    window.location.href = "view-post-logo.php" 
                                  })
                            })
                        </script>
                     ';
                
            }
        }else{
            echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "Failed",
                                    text: "You are failed to inserted data ",
                                    icon: "error",
                                  });
                            })
                        </script>
                     ';
        }
    }
}
add_logo();

// output logo
function Show_logo(){
    global $connection;
    $sql_select = "
                   SELECT * FROM `dblogo` ORDER BY `id` DESC ;  
                  ";
    $result = $connection -> query($sql_select);
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo '
                <tr>
                    <td>'.$row['id'].'</td>
                    <td><img width="80" height="60" src="assets/logo_image/'.$row['thumbnail'].'"/></td>
                    <td>'.$row['location'].'</td>
                    <td>'.$row['created_at'].'</td>
                    <td width="150px">
                    <form >
                        <a href="update-post-logo.php?id='.$row['id'].' " class="btn btn-primary" >Update</a>
                        <button type="button" name="remove_logo" remove-id="'.$row['id'].'" class="btn btn-danger btn-remove" data-bs-toggle="modal" data-bs-target="#exampleModal" >
                            Remove
                        </button>
                    </form>
                    </td>
                </tr>
            
            ';
        }
    }
}

// update logo
function UpdateLogo(){
    if(isset($_POST['accept_update_logo'])){
        $update_id = $_POST['update_id'];
        $new_img   = $_FILES['logo_file']['name'];
        $old_img   = $_POST['old_logo_file'];
        $location  = $_POST['logo_location'];
        if(empty($new_img)){
            $thumbnail = $old_img;
        }
        else{
            $thumbnail = date("YmdHis").'-'.$new_img;
            $parth    = 'assets/logo_image/'.$thumbnail;
            move_uploaded_file($_FILES['logo_file']['tmp_name'] , $parth);
        }
        if(!empty($location)){
            global $connection;
            $sql_update = "
                            UPDATE `dblogo` SET `thumbnail`='$thumbnail',`location`='$location' WHERE  `id` = '$update_id'
                          ";
            $result     = $connection -> query($sql_update);
            if($result){
                echo '
                    <script>
                        $(document).ready(function(){
                            swal({
                                title: "successfully",
                                text: "You are successfully to Update data ",
                                icon: "success",
                            }).then(function(){
                                window.location.href = "view-post-logo.php" 
                              })
                        })
                    </script>
                     ' ;
            }
        }
        else{
            echo '
                <script>
                    $(document).ready(function(){
                        swal({
                            title: "failed",
                            text: "You are fialed to Removed data ",
                            icon: "error",
                        });
                    })
                </script>
                 ' ;
        }
    }
}
UpdateLogo();

//remove logo
function RemoveLogo(){
    if(isset($_POST['accept_remove_logo'])){
        global $connection;
        $remove_id = $_POST['remove_id'];
        $sql_remove = " DELETE FROM `dblogo` WHERE `id` = '$remove_id' ";
        $result     =  $connection -> query($sql_remove);
        if($result) echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to Removed data ",
                                    icon: "success",
                                });
                            })
                        </script>
                         ' ;
    }
}
RemoveLogo();

// uplaod file
function upload_file($photo_name){
    $photo = date('YmdHis').''.$photo_name['name'];
    $parth = "assets/news_image/". $photo;
    move_uploaded_file($photo_name['tmp_name'],$parth);
    return $photo;
}

// add news
function addnews(){
    if(isset($_POST['accept_add_news'])){
        $post_by      =   $_SESSION['id'];
        $title        =   $_POST['title'];
        $category     =   $_POST['category'];
        $type         =   $_POST['type'];
        $banner       =   $_FILES['banner'];
        $thumbnail    =   $_FILES['thumbnail'];
        $description  =   $_POST['description'];
        if(!empty($title) && !empty($category) && !empty($type) && !empty($banner['name']) && !empty($thumbnail['name']) && !empty($description) ){
            $banner = upload_file($banner);
            $thumbnail = upload_file($thumbnail);
            global $connection;
            $sql = "
            INSERT INTO `dbnews`( `banner`, `thumbnail`, `category`, `type`, `title`, `description`, `post_by`) 
                        VALUES ( '$banner','$thumbnail','$category','$type','$title','$description', '$post_by');
                    ";
            $rs  = $connection -> query($sql);
            if($rs){
                echo '
                <script>
                    $(document).ready(function(){
                        swal({
                            title: "successfully",
                            text: "You are successfully to inserted data ",
                            icon: "success",
                          }).then(function(){
                            window.location.href = "view-post-news.php?initial=0" 
                          })
                    })
                </script>
             ';
            }
        }else{
            echo '
                    <script>
                        $(document).ready(function(){
                            swal({
                                title: "Failed",
                                text: "You are failed to inserted data ",
                                icon: "error",
                                });
                        })
                    </script>
                    ';
        }
    }
}
addnews();

// output nesw
function view_news_post( $initialize ){
    global $connection;
    $id = $_SESSION['id']; 
    $sql = "SELECT a.name , b.* FROM `dbuser` AS a INNER JOIN `dbnews` AS b ON a.id = b.post_by WHERE a.id = '$id' ORDER BY b.id DESC LIMIT $initialize,6 ";
    $rs  = $connection -> query($sql);
    while($rows = mysqli_fetch_assoc($rs)){
        echo '
            <tr>
                <td class="title" >'.$rows['title'].'</td>
                <td>'.$rows['type'].'</td>
                <td>'.$rows['category'].'</td>
                <td><img width="80" height="80"  src="assets/news_image/'.$rows['banner'].'" /></td>
                <td><img width="80" height="80"  src="assets/news_image/'.$rows['thumbnail'].'" / ></td>
                <td class="description" >'.$rows['description'].'</td>
                <td>'.$rows['name'].'</td>
                <td>'.$rows['viewer'].'</td>
                <td>'.$rows['created_at'].'</td>
                <td width="150px">
                    <a href="update-news.php?id='.$rows['id'].'"class="btn btn-primary">Update</a>
                    <button type="button" remove-id="'.$rows['id'].'" class="btn btn-danger btn-remove" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Remove
                    </button>
                </td>
            </tr>    
        ';
    }
    global $news_columnsize;
    $sqlcount = "SELECT count(b.id) AS 'total'  FROM `dbuser` AS a INNER JOIN `dbnews` AS b ON a.id = b.post_by WHERE a.id = '$id' ";
    $resultcound = $connection -> query($sqlcount);
    $row = mysqli_fetch_assoc($resultcound);
    $news_columnsize =  $row['total'];
}

// output pagination
function get_pagination(){
    $count = 0;
    $pagination = 1;
    global $news_columnsize;
    if($news_columnsize > 0){
        echo '
            <li>
                <a href="view-post-news.php?initial=0" class="btn me-1">'.$pagination.'</a>
            </li>
        ';
    }
    for($i = 1  ; $i <= $news_columnsize ; $i++){
        $count++;
        if($count > 6){
            $pagination++;
            echo '
                <li>
                    <a href="view-post-news.php?initial='.($i-1).'" class="btn me-1">'.$pagination.'</a>
                </li>
            ';
            $count = 1;
        }
    }
}

// remove news
function Remove_news(){
    if(isset($_POST['accept_remove'])){
        global $connection;
        $id_remove = $_POST['remove_id'];
        $sql = "DELETE FROM `dbnews` WHERE `id` = '$id_remove'";
        $result = $connection -> query($sql);
        if($result) echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to remove data ",
                                    icon: "success",
                                })
                            })
                        </script>
        ';
    }
}
Remove_news();

// update
function Update_news(){
    if(isset($_POST['accept_update_news'])){
        global $connection;
        $up_id          = $_POST['up_id'];
        $title          = $_POST['title'];
        $category       = $_POST['category'];
        $type           = $_POST['type'];
        $description    = $_POST['description'];
        $old_banner     = $_POST['old_banner'];
        $old_thumbnail  = $_POST['old_thumbnail'];
        $new_banner     = $_FILES['banner'];
        $new_thumbnail   = $_FILES['thumbnail'];
        if($new_banner['name']){
            $new_banner = upload_file($new_banner);
            $banner = $new_banner;
        }
        else{
            $banner = $old_banner;
        }
        if($new_thumbnail['name']){
            $new_thumbnail = upload_file($new_thumbnail);
            $thumbnail = $new_thumbnail;
        }
        else{
            $thumbnail = $old_thumbnail;
        }
        $sql = " UPDATE `dbnews` SET `banner`='$banner',`thumbnail`='$thumbnail',`category`='$category',`type`='$type',`title`='$title',`description`='$description' WHERE `id` = '$up_id'";
        $resule = $connection -> query($sql);
        if($resule) echo '
                        <script>
                                $(document).ready(function(){
                                    swal({
                                        title: "successfully",
                                        text: "You are successfully to Update news ",
                                        icon: "success",
                                    }).then(function(){
                                        window.location.href = "view-post-news.php?initial=0" 
                                    })
                                })
                            </script>
                         ';
    }
}
Update_news();

//output feedback
function get_feed_back(){
    global $connection;
    $sql = " SELECT * FROM `dbfeedback` WHERE 1 ORDER BY `id` DESC ";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)) 
    echo '
    <tr>
        <td>'.$row['username'].'</td>
        <td>'.$row['email'].'</td>
        <td>'.$row['address'].'</td>
        <td>'.$row['phonenumber'].'</td>
        <td>'.$row['date'].'</td>
        <td width="400px" >'.$row['message'].'</td>
        <td width="150px">
        <button type="button" remove-id="'.$row['id'].'" class="btn btn-danger btn-remove" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Remove
        </button>
    </td>
    </tr>
    ';
}

// remove feedback
function remove_feedback(){
    if(isset($_POST['remove_feedback'])){
        $id = $_POST['remove_id'];
        global $connection;
        $sql = " DELETE FROM `dbfeedback` WHERE `id` = '$id' ";
        $result = $connection -> query($sql);
        if($result) echo '
                <script>
                    $(document).ready(function(){
                        swal({
                            title: "successfully",
                            text: "You are successfully to remove data ",
                            icon: "success",
                        })
                    })
                </script>
        ';
    }
}
remove_feedback();

// social
function add_Scocial(){
    if(isset($_POST['accept_add_social'])){
        $image    = $_FILES['social_file']['name'];
        $location = $_POST['social_location'];
        $name     = $_POST['social_name'];
        $url      = $_POST['social_url'];
        if(!empty($image) && !empty($location) && !empty($url) && !empty($name) ){
            global $connection;
            $thumbnail = date('YmdHis').'-'.$image;
            $parth = 'assets/social_image/' . $thumbnail ;
            move_uploaded_file($_FILES['social_file']['tmp_name'] , $parth);
            $sql_insert = " INSERT INTO `dbsocial`( `name`, `thumbnail`, `url`, `location`) 
                                            VALUES ('$name','$thumbnail','$url','$location') ";
            $result = $connection -> query($sql_insert);
            if($result){
                echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to inserted data ",
                                    icon: "success",
                                  }).then(function(){
                                    window.location.href = "view-post-social.php" 
                                  })
                            })
                        </script>
                     ';
                
            }
        }else{
            echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "Failed",
                                    text: "You are failed to inserted data ",
                                    icon: "error",
                                  });
                            })
                        </script>
                     ';
        }
    }
}
add_Scocial();

function Show_social(){
    global $connection;
    $sql_select = "
                   SELECT * FROM `dbsocial` ORDER BY `id` DESC ;  
                  ";
    $result = $connection -> query($sql_select);
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo '
                    <tr>
                    <td><img width="80" height="60" src="assets/social_image/'.$row['thumbnail'].'"/></td>
                    <td>'.$row['name'].'</td>
                    <td>'.$row['location'].'</td>
                    <td class="url" >'.$row['url'].'</td>
                    <td>'.$row['created_at'].'</td>
                    <td width="150px">
                    <form >
                        <a href="update-social.php?id='.$row['id'].' " class="btn btn-primary" >Update</a>
                        <button type="button" name="remove_logo" remove-id="'.$row['id'].'" class="btn btn-danger btn-remove" data-bs-toggle="modal" data-bs-target="#exampleModal" >
                            Remove
                        </button>
                    </form>
                    </td>
                </tr>
            ';
        }
    }
}

function RemoveSocial(){
    if(isset($_POST['accept_remove_social'])){
        global $connection;
        $remove_id = $_POST['remove_id'];
        $sql_remove = " DELETE FROM `dbsocial` WHERE `id` = '$remove_id' ";
        $result     =  $connection -> query($sql_remove);
        if($result) echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to Removed data ",
                                    icon: "success",
                                });
                            })
                        </script>
                         ' ;
    }
}
RemoveSocial();

function UpdateSocial(){
    if(isset($_POST['accept_update_social'])){
    echo    $update_id = $_POST['update_id'];
    echo    $name      = $_POST['social_name'];
    echo    $url    = $_POST['social_url'];
    echo    $new_img   = $_FILES['new_social_file']['name'];
    echo    $old_img   = $_POST['old_social_file'];
    echo    $location  = $_POST['social_location'];
        if(empty($new_img)){
            $thumbnail = $old_img;
        }
        else{
            $thumbnail = date("YmdHis").'-'.$new_img;
            $parth    = 'assets/social_image/'.$thumbnail;
            move_uploaded_file($_FILES['new_social_file']['tmp_name'] , $parth);
        }
        if(!empty($location)){
            global $connection;
            $sql_update = "
                            UPDATE `dbsocial` SET `thumbnail`='$thumbnail',`location`='$location' , `name`='$name' , `url`='$url' WHERE  `id` = '$update_id'
                          ";
            $result     = $connection -> query($sql_update);
            if($result){
                echo '
                    <script>
                        $(document).ready(function(){
                            swal({
                                title: "successfully",
                                text: "You are successfully to Update data ",
                                icon: "success",
                            }).then(function(){
                                window.location.href = "view-post-social.php" 
                              })
                        })
                    </script>
                     ' ;
            }
        }
        else{
            echo '
                <script>
                    $(document).ready(function(){
                        swal({
                            title: "failed",
                            text: "You are fialed to Removed data ",
                            icon: "error",
                        });
                    })
                </script>
                 ' ;
        }
    }
}
UpdateSocial();

// review
function Add_review(){
    if(isset($_POST['accept_add_review'])){
        global $connection;
        echo $content = $_POST['content'];
        if(!empty($content)){
            $sql = "INSERT INTO `dbreview`( `content` ) VALUES ('$content')" ;
            $result = $connection -> query($sql);
            if($result){
                echo '
                    <script>
                        $(document).ready(function(){
                            swal({
                                title: "successfully",
                                text: "You are successfully to inserted data ",
                                icon: "success",
                            }).then(function(){
                                window.location.href = "view-post-review.php" 
                            })
                        })
                    </script>
                ';
            }
        }else{
            echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "Failed",
                                    text: "You are failed to inserted data ",
                                    icon: "error",
                                  });
                            })
                        </script>
                     ';
        }

    }
}
Add_review();

function Show_Rewiew(){
    global $connection;
    $sql_select = "
                   SELECT * FROM `dbreview` ORDER BY `id` DESC ;  
                  ";
    $result = $connection -> query($sql_select);
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo '
                <tr>
                    <td>'.$row['content'].'</td>
                    <td width="150px">
                    <form >
                        <a href="update-review.php?id='.$row['id'].' " class="btn btn-primary" >Update</a>
                        <button type="button" name="remove_logo" remove-id="'.$row['id'].'" class="btn btn-danger btn-remove" data-bs-toggle="modal" data-bs-target="#exampleModal" >
                            Remove
                        </button>
                    </form>
                    </td>
                </tr>
            ';
        }
    }
}
function RemoveReview(){
    if(isset($_POST['accept_remove_review'])){
        global $connection;
        $remove_id = $_POST['remove_id'];
        $sql_remove = " DELETE FROM `dbreview` WHERE `id` = '$remove_id' ";
        $result     =  $connection -> query($sql_remove);
        if($result) echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to Removed data ",
                                    icon: "success",
                                });
                            })
                        </script>
                         ' ;
    }
}
RemoveReview();

function UpdateReview(){
    if(isset($_POST['accept_update_review'])){
        global $connection;
        $id      = $_POST['update_id'];
        $content = $_POST['content'];
        if(!empty($content)){
            $sql = " UPDATE `dbreview` SET `content`='$content' WHERE `id`='$id' ";
            $result = $connection -> query($sql);
            if($result) {
                echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to Update data ",
                                    icon: "success",
                                }).then(function(){
                                    window.location.href = "view-post-review.php" 
                                  })
                            })
                        </script>
                         ' ;
            }
        }else{
            echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "Failed",
                                    text: "You are failed to update data ",
                                    icon: "error",
                                  });
                            })
                        </script>
                     ';
        }

    }
}
UpdateReview();