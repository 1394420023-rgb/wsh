<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

if(!isset($_SESSION['name'])){
    header('Location:login.php');
    exit;
}
$sql = "SELECT is_admin_identity FROM user WHERE username= :user";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user' => $_SESSION['name']]);
$row = $stmt->fetch();
if(!$row || $row['is_admin_identity'] !== 1){
    echo '你不是管理员用户无权访问';
    exit;
}

if(isset($_GET['id']) && isset($_GET['to'])){
    $id = $_GET['id'];
    $to = $_GET['to'];
    $sql = "UPDATE user SET is_admin_identity = :admin WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id , ':admin' => $to ]);
    header('Location:admin.php');
    exit;
}

if(!empty($_GET['delid'])){
    $sql = "DELETE FROM user WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => test_input($_GET['delid'])]);
    header('Location:admin.php');
    exit;
}

$x=[];
if(isset($_FILES['myfile']) && !empty($_FILES['myfile']['name'][0])){
    $filecount = count($_FILES['myfile']['name']);
    $allowed_mime = array('image/jpeg', 'image/png', 'image/gif');
    $allowed_ext  = array('jpg', 'jpeg', 'png', 'gif');

    for ($i = 0; $i < $filecount; $i++) {
        $name = $_FILES['myfile']['name'][$i];
        $tmpname = $_FILES['myfile']['tmp_name'][$i];

        if (empty($tmpname)) {
            goto END;
        }

        $info = finfo_open(FILEINFO_MIME_TYPE);
        $type = finfo_file($info, $tmpname);
        finfo_close($info);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($type, $allowed_mime) || !in_array($ext, $allowed_ext)) {
            $x[] = "文件 $name 不合法！原因：文件类型或后缀不正确";
            goto END;
        }

        $info = @getimagesize($tmpname);
        if ($info === false) {
            $x[] = '只允许图片上传';
            goto END;
        }

        $width = $info[0];
        $height = $info[1];
        if ($width > 4000 || $height > 4000) {
            $x[] = "文件 $name 不合法！原因：图片尺寸超过 4000×4000";
            goto END;
        }

        $content = file_get_contents($tmpname);
        $forbidden = array('<?php', '<?PHP');
        $is_danger = false;
        foreach ($forbidden as $value) {
            if (strpos($content, $value) !== false) {
                $is_danger = true;
                break;
            }
        }
        if ($is_danger) {
            $x[] = "文件 $name 不合法！原因：包含危险代码";
            goto END;
        }

        $size = $_FILES['myfile']['size'][$i];
        $maxsize = 20971520;

        if ($size > $maxsize) {
            $x[] = "文件 $name 不合法！原因：文件超过 20MB 限制";
            goto END;
        }

        $newname = bin2hex(random_bytes(16)) . 'CSS版本' . $ext;
        if (move_uploaded_file($tmpname, 'upload/' . $newname)) {
            $x[] = 'upload/' . $newname;
        } else {
            $x[] = '文件上传失败';
        }
    }
    END:
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <title>管理员界面</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <style>
        /*
         * 选择器类型：通配符选择器
         * 选择器：*
         * 作用：匹配所有元素，清除默认边距，统一盒模型
         */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：body
         * 作用：设置页面整体背景、字体、居中、最大宽度、定位基准
         */
        body {
            min-height: 100vh;
            background: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', Roboto, Helvetica, Arial, sans-serif;
            padding: 40px 20px;
            color: #1d1d1f;
            max-width: 720px;
            margin: 0 auto;
            position: relative;
            overflow-x: hidden;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.bg-glow
         * 作用：背景光晕容器，全屏固定、层级置底、不影响点击
         */
        .bg-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.bg-glow span
         * 作用：统一所有光晕圆点样式：圆形、模糊、透明、绑定动画
         */
        .bg-glow span {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.06;
            animation: float 30s infinite alternate ease-in-out;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-glow span:nth-child(1)
         * 作用：单独设置第一个光晕大小、颜色、位置
         */
        .bg-glow span:nth-child(1) {
            width: 600px;
            height: 600px;
            background: #a0c4ff;
            top: -200px;
            left: -150px;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-glow span:nth-child(2)
         * 作用：单独设置第二个光晕大小、颜色、位置、动画时长
         */
        .bg-glow span:nth-child(2) {
            width: 500px;
            height: 500px;
            background: #fbc4ab;
            bottom: -150px;
            right: -100px;
            animation-duration: 35s;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-glow span:nth-child(3)
         * 作用：单独设置第三个光晕居中、更小透明度、动画时长
         */
        .bg-glow span:nth-child(3) {
            width: 400px;
            height: 400px;
            background: #cdb4db;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-duration: 25s;
            opacity: 0.04;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes float
         * 作用：定义光晕缓慢位移+缩放的呼吸动画
         */
        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(80px, 60px) scale(1.15); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.page-title
         * 作用：页面大标题样式：居中、加粗、字号、间距
         */
        .page-title {
            position: relative;
            z-index: 1;
            font-size: 28px;
            font-weight: 700;
            color: #1d1d1f;
            text-align: center;
            margin-bottom: 32px;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：.page-title::after
         * 作用：在标题下方生成一条渐变装饰线
         */
        .page-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #a0c4ff, #fbc4ab);
            margin: 10px auto 0;
            border-radius: 4px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.upload-card
         * 作用：上传区域毛玻璃卡片容器，圆角、阴影、弹性布局
         */
        .upload-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(40px) saturate(1.4);
            -webkit-backdrop-filter: blur(40px) saturate(1.4);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.06), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            padding: 32px 36px;
            margin-bottom: 32px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            transition: box-shadow 0.4s ease;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.upload-card:hover
         * 作用：上传卡片悬浮时加深阴影，增强层次感
         */
        .upload-card:hover {
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
        }

        /*
         * 选择器类型：属性选择器
         * 选择器：input[type="file"]
         * 作用：匹配文件选择输入框，设置外观、自适应宽度
         */
        input[type="file"] {
            flex: 1;
            min-width: 200px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            padding: 10px 16px;
            color: #1d1d1f;
            font-size: 14px;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：input[type="file"]:hover
         * 作用：文件框悬浮加深边框
         */
        input[type="file"]:hover {
            border-color: rgba(0, 0, 0, 0.12);
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：input[type="file"]::file-selector-button
         * 作用：自定义文件选择框内的按钮样式
         */
        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            margin-right: 12px;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        /*
         * 选择器类型：伪类+伪元素
         * 选择器：input[type="file"]::file-selector-button:hover
         * 作用：文件按钮悬浮降低透明度
         */
        input[type="file"]::file-selector-button:hover {
            opacity: 0.85;
        }

        /*
         * 选择器类型：属性选择器
         * 选择器：input[type="submit"]
         * 作用：匹配提交按钮，设置渐变、圆角、阴影
         */
        input[type="submit"] {
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(160, 196, 255, 0.3);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：input[type="submit"]:hover
         * 作用：提交按钮悬浮上浮+放大阴影
         */
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(160, 196, 255, 0.4);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：input[type="submit"]:active
         * 作用：提交按钮点击复位
         */
        input[type="submit"]:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.upload-msg
         * 作用：上传提示信息条目，毛玻璃小卡片样式
         */
        .upload-msg {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 12px;
            padding: 12px 20px;
            margin: 6px 0;
            font-size: 14px;
            color: #1d1d1f;
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: background 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.upload-msg:hover
         * 作用：提示条目悬浮背景变白
         */
        .upload-msg:hover {
            background: rgba(255, 255, 255, 0.95);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-wrap
         * 作用：用户列表外层大容器，统一毛玻璃卡片风格
         */
        .user-wrap{
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(40px) saturate(1.4);
            -webkit-backdrop-filter: blur(40px) saturate(1.4);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.06);
            padding: 24px;
            margin-bottom: 32px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-item
         * 作用：单条用户信息布局，弹性左右分布、底部分隔线
         */
        .user-item{
            padding: 16px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.user-item:last-child
         * 作用：最后一条用户去掉下边框，避免多余线条
         */
        .user-item:last-child{
            border-bottom: none;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-name
         * 作用：用户名字体大小、加粗、颜色
         */
        .user-name{
            font-size: 16px;
            font-weight: 600;
            color: #1d1d1f;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-role
         * 作用：角色标签行字号、上边距
         */
        .user-role{
            font-size: 13px;
            margin-top:4px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.admin-tag
         * 作用：管理员标签蓝色样式
         */
        .admin-tag{
            color:#3b82f6;
            background:rgba(59,130,246,.08);
            padding:2px 8px;
            border-radius:6px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.normal-tag
         * 作用：普通用户标签灰色样式
         */
        .normal-tag{
            color:#6b7280;
            background:rgba(156,163,175,.08);
            padding:2px 8px;
            border-radius:6px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-btn-group
         * 作用：按钮组弹性横向排列，设置间距
         */
        .user-btn-group{
            display:flex;
            gap:10px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-btn
         * 作用：用户操作按钮通用样式、圆角、过渡
         */
        .user-btn{
            padding:8px 14px;
            border-radius:12px;
            text-decoration:none;
            font-size:13px;
            font-weight:600;
            transition:0.3s ease;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-set
         * 作用：升降级按钮蓝色主题
         */
        .btn-set{
            background:rgba(59,130,246,.08);
            color:#3b82f6;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-set:hover
         * 作用：升降级按钮悬浮加深背景
         */
        .btn-set:hover{
            background:rgba(59,130,246,.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-del
         * 作用：删除按钮红色主题
         */
        .btn-del{
            background:rgba(239,68,68,.08);
            color:#ef4444;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-del:hover
         * 作用：删除按钮悬浮加深背景
         */
        .btn-del:hover{
            background:rgba(239,68,68,.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-exit
         * 作用：退出按钮大圆角、居中、半透毛玻璃
         */
        .btn-exit {
            position: relative;
            z-index: 1;
            display: block;
            margin: 40px auto 0;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 50px;
            padding: 12px 48px;
            color: #86868b;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-exit:hover
         * 作用：退出按钮悬浮变白、上浮、加深阴影
         */
        .btn-exit:hover {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(0, 0, 0, 0.1);
            color: #1d1d1f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-exit:active
         * 作用：退出按钮点击复位
         */
        .btn-exit:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 600px)
         * 作用：屏幕≤600px 手机端适配，改为垂直布局、缩小边距
         */
        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }
            .upload-card {
                padding: 24px 20px;
                flex-direction: column;
                align-items: stretch;
            }
            .user-item{
                flex-direction:column;
                align-items:flex-start;
                gap:12px;
            }
            .page-title {
                font-size: 24px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px 进一步缩小标题字号
         */
        @media (max-width: 360px) {
            .page-title {
                font-size: 20px;
            }
        }

        /*
         * 选择器类型：伪元素滚动条选择器
         * 选择器：::-webkit-scrollbar
         * 作用：设置全局滚动条宽度
         */
        ::-webkit-scrollbar { width: 4px; }

        /*
         * 选择器类型：伪元素滚动条选择器
         * 选择器：::-webkit-scrollbar-track
         * 作用：滚动条轨道设为透明
         */
        ::-webkit-scrollbar-track { background: transparent; }

        /*
         * 选择器类型：伪元素滚动条选择器
         * 选择器：::-webkit-scrollbar-thumb
         * 作用：设置滚动条滑块颜色和圆角
         */
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.06); border-radius: 10px; }
    </style>
</head>
<body>

<div class="bg-glow">
    <span></span>
    <span></span>
    <span></span>
</div>

<h1 class="page-title">⚙️ 管理员面板</h1>

<div class="upload-card">
    <form method="post" action="" enctype="multipart/form-data" style="display: contents;">
        <input type="file" name="myfile[]" multiple>
        <input type="submit" value="上传图片">
    </form>
</div>

<?php foreach ($x as $v): ?>
    <div class="upload-msg"><?php echo $v ?></div>
<?php endforeach; ?>

<div class="user-wrap">
    <?php
    $sql= $pdo->query("SELECT * FROM user ");
    while($row = $sql->fetch()):
        ?>
        <div class="user-item">
            <div>
                <div class="user-name"><?php echo $row['username'] ?></div>
                <div class="user-role">
                    <?php if($row['is_admin_identity'] == 1): ?>
                        <span class="admin-tag">管理员</span>
                    <?php else: ?>
                        <span class="normal-tag">普通用户</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="user-btn-group">
                <?php if ($row['is_admin_identity']==1): ?>
                    <a href="?id=<?php echo $row['id'] ?>&to=0" class="user-btn btn-set">降级为普通用户</a>
                <?php else: ?>
                    <a href="?id=<?php echo $row['id'] ?>&to=1" class="user-btn btn-set">升级为管理员用户</a>
                <?php endif; ?>
                <a href="?delid=<?php echo $row['id'] ?>" class="user-btn btn-del" onclick="return confirm('确认删除?')">删除用户</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<button class="btn-exit" onclick="window.location.href='logout.php'">退出系统</button>

</body>
</html>