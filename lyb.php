<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

if(!isset($_SESSION['name'])){
    header('Location: login.php');
    exit;
}
$login_user = test_input($_SESSION['name']);

if(!empty($_GET['id'])){
    $sql ="DELETE FROM lyb WHERE id = :id AND username = :user";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => test_input($_GET['id']), ':user' => $login_user]);
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $content = test_input($_POST['content']);
    if(!empty($content)){
        $sql ="INSERT INTO lyb (username,content) VALUES (:username,:content)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $login_user, ':content' => $content]);
    }
}
?>
<!DOCTYPE html>
<html lang="cn">
<head>
    <title>留言板</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <style>
        /*
         * 选择器类型：通配符选择器
         * 选择器：*
         * 作用：清除所有元素默认内外边距，统一盒模型为border-box
         */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：body
         * 作用：设置页面整体居中、背景、字体、最小高度、内边距、基础样式
         */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 40px 20px;
            color: #1d1d1f;
            position: relative;
            overflow-x: hidden;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.bg-glow
         * 作用：背景光晕容器，全屏固定、层级置底、不影响鼠标点击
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
         * 作用：统一所有光晕圆点样式：圆形、模糊、透明、绑定浮动动画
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
         * 作用：选中第1个光晕，单独设置大小、颜色、位置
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
         * 作用：选中第2个光晕，单独设置大小、颜色、位置、动画时长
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
         * 作用：选中第3个光晕，居中显示、更低透明度、自定义动画时长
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
         * 作用：定义光晕缓慢位移+缩放的呼吸浮动动画
         */
        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(80px, 60px) scale(1.15); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.card
         * 作用：留言主卡片，毛玻璃效果、大圆角、阴影、边框、过渡动画
         */
        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(40px) saturate(1.4);
            -webkit-backdrop-filter: blur(40px) saturate(1.4);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.06), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            padding: 44px 36px 36px;
            transition: box-shadow 0.4s ease, transform 0.4s ease;
            margin-bottom: 32px;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.card:hover
         * 作用：卡片悬浮时上浮、加深阴影、增强层次感
         */
        .card:hover {
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            transform: translateY(-4px);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.card-title
         * 作用：卡片主标题，大号字体、加粗、居中、字间距紧凑
         */
        .card-title {
            font-size: 28px;
            font-weight: 700;
            color: #1d1d1f;
            text-align: center;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.card-subtitle
         * 作用：卡片副标题，灰色小字、居中、说明性文字
         */
        .card-subtitle {
            font-size: 14px;
            color: #86868b;
            text-align: center;
            margin-bottom: 28px;
            font-weight: 400;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-label
         * 作用：用户名标签，灰色小字、设置下边距
         */
        .user-label {
            font-size: 14px;
            color: #86868b;
            margin-bottom: 12px;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.user-label span
         * 作用：用户名高亮文字，蓝色、加粗
         */
        .user-label span {
            color: #3b82f6;
            font-weight: 600;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：textarea
         * 作用：留言输入框，宽度、最小高度、内边距、背景、边框、圆角
         */
        textarea {
            width: 100%;
            min-height: 120px;
            padding: 16px 18px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            outline: none;
            color: #1d1d1f;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s ease;
            resize: vertical;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：textarea:focus
         * 作用：输入框聚焦时高亮、变色、加发光阴影
         */
        textarea:focus {
            border-color: #a0c4ff;
            box-shadow: 0 0 0 4px rgba(160, 196, 255, 0.15);
            background: rgba(255, 255, 255, 0.9);
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：textarea::placeholder
         * 作用：设置输入框占位文字颜色
         */
        textarea::placeholder {
            color: rgba(0, 0, 0, 0.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-submit
         * 作用：提交按钮，渐变背景、大圆角、白色文字、阴影、过渡动画
         */
        .btn-submit {
            width: 100%;
            padding: 14px 20px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            margin-top: 20px;
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            color: #fff;
            box-shadow: 0 4px 20px rgba(160, 196, 255, 0.3);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-submit:hover
         * 作用：提交按钮悬浮时上浮、变亮、放大阴影
         */
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(160, 196, 255, 0.4);
            background: linear-gradient(135deg, #b0d4ff, #ffd4bb);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-submit:active
         * 作用：提交按钮点击时复位，形成按压反馈
         */
        .btn-submit:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(160, 196, 255, 0.2);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.message-item
         * 作用：单条留言卡片，弹性布局、毛玻璃、圆角、边框、过渡动画
         */
        .message-item {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px) saturate(1.2);
            -webkit-backdrop-filter: blur(20px) saturate(1.2);
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.04);
            padding: 16px 20px;
            margin-bottom: 12px;
            color: #1d1d1f;
            font-size: 15px;
            line-height: 1.6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.message-item:hover
         * 作用：留言悬浮时右移、变白、加深阴影
         */
        .message-item:hover {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(0, 0, 0, 0.08);
            transform: translateX(4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：.message-item::before
         * 作用：在留言前插入装饰小图标
         */
        .message-item::before {
            content: "📝 ";
            opacity: 0.7;
            margin-right: 4px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.delete-link
         * 作用：删除按钮，红色主题、小尺寸、圆角、浅背景、边框
         */
        .delete-link {
            color: #ef4444;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 10px;
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.1);
            transition: all 0.3s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.delete-link:hover
         * 作用：删除按钮悬浮时加深背景、变色、轻微放大
         */
        .delete-link:hover {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.2);
            color: #dc2626;
            transform: scale(1.02);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.delete-link:active
         * 作用：删除按钮点击时缩小回弹
         */
        .delete-link:active {
            transform: scale(0.96);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-back
         * 作用：返回按钮，浅白底、灰字、圆角、边框、毛玻璃、过渡动画
         */
        .btn-back {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
            padding: 12px 20px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 14px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            margin-top: 8px;
            background: rgba(255, 255, 255, 0.6);
            color: #86868b;
            backdrop-filter: blur(10px);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-back:hover
         * 作用：返回按钮悬浮时变白、变黑字、轻微上浮
         */
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(0, 0, 0, 0.1);
            color: #1d1d1f;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-back:active
         * 作用：返回按钮点击时复位
         */
        .btn-back:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 560px)
         * 作用：手机端≤560px，缩小卡片、输入框、按钮，留言垂直布局
         */
        @media (max-width: 560px) {
            .card {
                padding: 32px 24px 28px;
                border-radius: 20px;
            }
            textarea {
                min-height: 100px;
                padding: 14px 16px;
                font-size: 14px;
            }
            .btn-submit {
                padding: 12px;
                font-size: 15px;
            }
            .message-item {
                padding: 14px 16px;
                font-size: 14px;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .delete-link {
                align-self: flex-end;
            }
            .btn-back {
                padding: 10px 16px;
                font-size: 14px;
            }
            .card-title {
                font-size: 24px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px，进一步压缩所有尺寸
         */
        @media (max-width: 360px) {
            .card {
                padding: 24px 16px 20px;
            }
            textarea {
                min-height: 80px;
                padding: 12px 14px;
                font-size: 13px;
            }
            .message-item {
                padding: 12px 14px;
                font-size: 13px;
            }
            .btn-back {
                font-size: 13px;
                padding: 8px 14px;
            }
            .card-title {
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
         * 作用：设置滚动条滑块颜色、圆角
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

<div class="card">
    <div class="card-title">💬 留言板</div>
    <div class="card-subtitle">写下你想说的话</div>

    <form method="post" action="">
        <div class="user-label">用户名：<span><?php echo $login_user ?></span></div>
        <textarea name="content" row="5" required placeholder="说点什么吧："></textarea>
        <button type="submit" class="btn-submit">提交留言</button>
    </form>
</div>

<?php
$stmt = $pdo->prepare("SELECT * FROM lyb WHERE username = :user");
$stmt->execute([':user' => $login_user]);
while($row = $stmt->fetch()): ?>
    <div class="message-item">
        <span>留言内容：<?php echo test_input($row['content']) ?></span>
        <a href="?id=<?php echo $row['id'] ?>" class="delete-link">删除</a>
    </div>
<?php endwhile; ?>

<button class="btn-back" onclick="window.location.href='welcom.php'">返回欢迎页</button>

</body>
</html>