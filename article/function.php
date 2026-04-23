<!-- @import jquery & sweet alert  -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<?php 
include '../admin/connection.php' ;
// output log header and footer
function get_logo_header_footer($location){
    global $connection;
    $sql = " SELECT * FROM `dblogo` WHERE `location` = '$location' ORDER BY `id` DESC ";
    $result = $connection ->query($sql);
    if($result){
        $row =  mysqli_fetch_assoc($result);
        return $row['thumbnail'];
    }
}
// output top1,2,3 trending news title
function get_top_1_2_3_trending_news_title(){
    global $connection;
    $sql = "SELECT * FROM `dbnews` ORDER BY `viewer` DESC LIMIT 3";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)){
        echo '
                <i class="fas fa-angle-double-right"></i>
                <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">'.$row['title'].'</a> &ensp;
            ';
    }    
}

// output top1 trending news
function get_top1_trending_news(){
    global $connection;
    $sql = "SELECT * FROM `dbnews` ORDER BY `viewer` DESC LIMIT 1";
    $result = $connection -> query($sql);
    if($result){
        $row = mysqli_fetch_assoc($result);
        echo '
                <figure>
                    <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                        <div class="thumbnail">
                            <img width="730"; height="415"; src="../admin/assets/news_image/'.$row['banner'].'" alt="">
                            <div class="title">
                                '.$row['title'].'
                            </div>
                        </div>
                    </a>
                </figure>
            ';
    }    
}
// output top2,3 trending news
function get_top2_3_trending_news(){
    global $connection;
    $sql = "SELECT * FROM `dbnews` ORDER BY `viewer` DESC LIMIT 1,2";
    $result = $connection -> query($sql);
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo'
                <div class="col-12">
                    <figure>
                        <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                            <div class="thumbnail">
                                <img width="350px"; height="200px"; src="../admin/assets/news_image/'.$row['banner'].'" alt="">
                            <div class="title">
                                '.$row['title'].'
                            </div>
                            </div>
                        </a>
                    </figure>
                </div>    
            ';
        }
    }    
}
// output top3 new news
function get_all_news_by_category($category){
    global $connection;
    $sql = "SELECT * FROM `dbnews` WHERE `category` = '$category' ORDER BY `id` DESC LIMIT 3 ";
    $result = $connection -> query($sql);
    if($result){
        while($row = mysqli_fetch_assoc($result)){
            echo '
                <div class="col-4">
                    <figure>
                        <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                            <div class="thumbnail">
                                <img width="350"; height="200"; src="../admin/assets/news_image/'.$row['banner'].'" alt="">
                            <div class="title">
                                '.$row['title'].'
                            </div>
                            </div>
                        </a>
                    </figure>
                </div>
                ';
        }
    } 
}

// increase number of viewer
function get_view($id){
    global $connection;
    $sql = " UPDATE `dbnews` SET `viewer` = `viewer`+1 WHERE `id` = '$id' ";
    $connection -> query($sql);
}

// output relate news
function get_relate_news( $id , $category){
    global $connection;
    $sql = "SELECT * FROM `dbnews` WHERE `category` = '$category' and `id` != '$id' ORDER BY `id` DESC LIMIT 2 ";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)){
        echo '
            <figure>
                <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                    <div class="thumbnail">
                        <img width="350px" height="200px" src="../admin/assets/news_image/'.$row['thumbnail'].'" alt="">
                    </div>
                    <div class="detail">
                        <h3 class="title">'.$row['title'].'</h3>
                        <div class="date">'.$row['created_at'].'</div>
                        <div class="description">'.$row['description'].'</div>
                    </div>
                </a>
            </figure>
        ';
    }
}

// output sport news , socail news , entertainment news
function get_news_by_category_type($category , $type , $initialize){
    global $connection;
    global $news_columnsize;
    $sql = "SELECT * FROM `dbnews` WHERE `category` = '$category' and `type` = '$type' ORDER BY `id` DESC LIMIT $initialize,6 ";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)){
        echo '
            <div class="col-4">
                <figure>
                    <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                        <div class="thumbnail">
                            <img width="350px" height="200px" src="../admin/assets/news_image/'.$row['thumbnail'].'" alt="">
                        </div>
                        <div class="detail">
                            <h3 class="title">'.$row['title'].'</h3>
                            <div class="date">'.$row['created_at'].'</div>
                            <div class="description">'.$row['description'].'</div>
                        </div>
                    </a>
                </figure>
            </div>
            ';
    }
    $sqlcount = "SELECT count(id) AS 'total'  FROM `dbnews` WHERE `category` = '$category' and `type` = '$type' ";
    $resultcound = $connection -> query($sqlcount);
    $row = mysqli_fetch_assoc($resultcound);
    $news_columnsize =  $row['total'];
}
// output pagination
function get_pagination_by_category_type($category , $type ){
        $count = 0;
        $pagination = 1;
        global $news_columnsize;
        if($news_columnsize > 0){
            echo '
                <li>
                    <a href="news-by-category-type.php?type='.$type.'&category='.$category.'&initial=0">'.$pagination.'</a>
                </li>
            ';
        }
        for($i = 1  ; $i <= $news_columnsize ; $i++){
            $count++;
            if($count > 6){
                $pagination++;
                echo '
                    <li>
                        <a href="news-by-category-type.php?type='.$type.'&category='.$category.'&initial='.($i-1).'">'.$pagination.'</a>
                    </li>
                ';
                $count = 1;
            }
        }
}

// search news
function Search_news(){
    global $connection;
    $search = $_GET['query'];
    $sql = " SELECT * FROM `dbnews` WHERE `title` LIKE '%$search%' OR `description` LIKE '%$search%' OR `category` LIKE '%$search%' OR `type` LIKE '%$search%' ";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)){
        echo '
            <div class="col-4">
                <figure>
                    <a href="news-detail.php?id='.$row['id'].'&category='.$row['category'].'">
                        <div class="thumbnail">
                            <img width="350px" height="200px" src="../admin/assets/news_image/'.$row['thumbnail'].'" alt="">
                        </div>
                        <div class="detail">
                            <h3 class="title">'.$row['title'].'</h3>
                            <div class="date">'.$row['created_at'].'</div>
                            <div class="description">'.$row['description'].'</div>
                        </div>
                    </a>
                </figure>
            </div>
        ';
    }
}

// send feedback
function feedback(){
    global $connection;
    if(isset($_POST['btn_message'])){
       $username = $_POST['username'];
       $email    = $_POST['email'];
       $address  = $_POST['address'];
       $phonenumber = $_POST['phonenumber'];
       $message    = $_POST['message'];

       $sql = " INSERT INTO `dbfeedback`(`username`, `email`, `phonenumber`, `address`, `message`) 
                                VALUES ('$username','$email','$phonenumber','$address','$message') 
              ";
       $result = $connection -> query($sql);
       if($result) echo '
                        <script>
                            $(document).ready(function(){
                                swal({
                                    title: "successfully",
                                    text: "You are successfully to sended Feed Back news ",
                                    icon: "success",
                                })
                            })
                        </script>
                        ';
    }
}
feedback();

// output review
function get_review(){
    global $connection ;
    $sql = " SELECT * FROM `dbreview` WHERE 1 ORDER BY  `id` DESC  LIMIT 1 ";
    $result = $connection -> query($sql);
    if($result) $row = mysqli_fetch_assoc($result);
    echo '
        <div class="description">
            '.$row['content'].'
        </div>
    ';
}

// output social
function get_social($location){
    global $connection;
    $sql = " SELECT * FROM `dbsocial` WHERE `location` = '$location' ORDER BY `id` DESC ";
    $result = $connection -> query($sql);
    while($row = mysqli_fetch_assoc($result)){
        if($location == 'Header'){
            echo '
                <li>
                    <img src="../admin/assets/social_image/'.$row['thumbnail'].'" width="40px"> <a href="'.$row['url'].'" target="_blank" >'.$row['name'].'</a>
                </li>
            ';
        }
        if($location == 'Footer'){
            echo'
                <li>
                    <a href="'.$row['url'].'" target="_blank" ><img width="40px" height="40px" src="../admin/assets/social_image/'.$row['thumbnail'].'"  alt=""> </a>
                </li>
            ';
        }
    }
}

