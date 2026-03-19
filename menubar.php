<?php 

$type = $_SESSION['actype'];
   $userid =  $_SESSION['userid'];

?>
<?php if($type == 'ADMIN'){?>
<nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <div class="">
                           

                          
                            </div>
                        
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Menus</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="active">
                                    <a href="dashboard.php">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
                                        <span class="pcoded-mtext"  data-i18n="nav.basic-components.main">Manage Records</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                         <li class=" ">
                                            <a href="tools.php">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">All</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class=" ">
                                            <a href="tools.php?id=t">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Tools/Equipment</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class=" ">
                                            <a href="tools.php?id=r">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">Raise Organic</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                         <li class=" ">
                                            <a href="tools.php?id=p">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">Produce Organic</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        
                                      

                                    </ul>
                                </li>
                            </ul>
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.forms">System Users</div>
                            <ul class="pcoded-item pcoded-left-item">
                                 <li>
                                    <a href="allusers.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>Al</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">All Users</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="staff.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>ST</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Staff</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="students.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>ST</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Student</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="farmer.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>ST</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Farmers</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                
                            </ul>

                         
                    </nav>
                    <?php }elseif($type == 'STUDENTS'){?>
     <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <div class="">
                           

                          
                            </div>
                        
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Menus</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="active">
                                    <a href="dashboard.php">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
                                        <span class="pcoded-mtext"  data-i18n="nav.basic-components.main">Manage Records</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                      
                                        <?php
                                            $r = mysqli_query($conn,"Select * from users where userid='$userid'");
                                                      
                                                   
                                                        while($rowr = mysqli_fetch_array($r))
                                                        {  
$coc1 =  $rowr['coc1'];
$coc2 =  $rowr['coc2'];
$coc3 =  $rowr['coc3'];
$coc4 =  $rowr['coc4'];
$coc5 =  $rowr['coc5'];
$coc6 =  $rowr['coc6'];
                                                        }

                                        ?>
                                        <?php if(($coc1 == '1')){?>
<li class=" ">
                                            <a href="tools.php?id=r">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">COC 1 - RAISE ORGANIC CHICKEN</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                      <?php  }
                                        ?>
                                       <?php if(($coc2 == '1')){?>
                                         <li class=" ">
                                            <a href="tools.php?id=p">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">COC 2 - PRODUCE ORGANIC VEGETABLES</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                         <?php  }
                                        ?>
                                            <?php if(($coc3 == '1')){?>
                                         <li class=" ">
                                            <a href="tools.php?id=p">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">COC 3 - MANUFACTURE ORGANIC FERTILIZER</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                           <?php  }
                                        ?>
                                      

                                    </ul>
                                </li>
                            </ul>
                       

                          

                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.other">Transactions</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li >
                                         <a href="cocstatus.php">
                                        <span class="pcoded-micon"><i class="ti-direction-alt"></i><b>C</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Completed Competencies</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                  
                                </li>
                                <li >
                                         <a href="borrowed.php">
                                        <span class="pcoded-micon"><i class="ti-direction-alt"></i><b>B</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Borrowed</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                  
                                </li>
                                  <li>
                                    <a href="returned.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>R</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Returned</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
<?php }elseif($type == 'FARMER'){?>
     <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <div class="">
                           

                          
                            </div>
                        
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Menus</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="active">
                                    <a href="dashboard.php">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
                                        <span class="pcoded-mtext"  data-i18n="nav.basic-components.main">Manage Records</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                         <li class=" ">
                                            <a href="tools.php">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">All</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class=" ">
                                            <a href="tools.php?id=t">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Tools/Equipment</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        <li class=" ">
                                            <a href="tools.php?id=r">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">Raise Organic</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                         <li class=" ">
                                            <a href="tools.php?id=p">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.breadcrumbs">Produce Organic</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                        
                                      

                                    </ul>
                                </li>
                            </ul>
                       

                          

                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.other">Transactions</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li >
                                         <a href="borrowed.php">
                                        <span class="pcoded-micon"><i class="ti-direction-alt"></i><b>C</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Completed Task</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                  
                                </li>
                                <li >
                                         <a href="borrowed.php">
                                        <span class="pcoded-micon"><i class="ti-direction-alt"></i><b>B</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Borrowed</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                  
                                </li>
                                  <li>
                                    <a href="returned.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>R</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Returned</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
    <?php }elseif($type == 'STAFF'){?>
     <nav class="pcoded-navbar">
                        <div class="sidebar_toggle"><a href="#"><i class="icon-close icons"></i></a></div>
                        <div class="pcoded-inner-navbar main-menu">
                            <div class="">
                           

                          
                            </div>
                        
                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.navigation">Menus</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li class="active">
                                    <a href="dashboard.php">
                                        <span class="pcoded-micon"><i class="ti-home"></i><b>D</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Dashboard</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li class="pcoded-hasmenu">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-layout-grid2-alt"></i></span>
                                        <span class="pcoded-mtext"  data-i18n="nav.basic-components.main">Manage Records</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                                     <li>
                                    <a href="students.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>ST</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Student</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="farmer.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>ST</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Farmers</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                                       
                                        <li class=" ">
                                            <a href="tools.php?id=t">
                                                <span class="pcoded-micon"><i class="ti-angle-right"></i></span>
                                                <span class="pcoded-mtext" data-i18n="nav.basic-components.alert">Tools/Equipment</span>
                                                <span class="pcoded-mcaret"></span>
                                            </a>
                                        </li>
                                       
                                        
                            

                                    </ul>
                                </li>
                            </ul>
                       

                          

                            <div class="pcoded-navigatio-lavel" data-i18n="nav.category.other">Transactions</div>
                            <ul class="pcoded-item pcoded-left-item">
                                <li >
                                         <a href="borrower.php">
                                        <span class="pcoded-micon"><i class="ti-direction-alt"></i><b>B</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Borrower</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                  
                                </li>
                                  <li>
                                    <a href="returned.php">
                                        <span class="pcoded-micon"><i class="ti-layers"></i><b>R</b></span>
                                        <span class="pcoded-mtext" data-i18n="nav.form-components.main">Returned</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>
<?php }?>