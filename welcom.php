<?php
session_start();
include("pdo_connect.php");
require("test_input.php");

if(!isset($_SESSION['name'])){
    header('Location: login.php');
    exit;
}

$sql = 'SELECT is_admin_identity FROM user WHERE username = :username';
$stmt = $pdo->prepare($sql);
$stmt->execute([':username'=>$_SESSION['name']]);
$row = $stmt->fetch();
$admin = ($row && $row['is_admin_identity'] == 1);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>欢迎回来</title>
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
            justify-content: center;
            align-items: center;
            background: #f5f5f7;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb
         * 作用：设置背景光晕基础样式：圆形、模糊、透明、不影响点击
         */
        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.08;
            z-index: 0;
            pointer-events: none;
            will-change: transform;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb--1
         * 作用：第1个蓝色光晕，设置大小、颜色、位置、浮动动画
         */
        .glow-orb--1 {
            width: 600px;
            height: 600px;
            background: #a0c4ff;
            top: -200px;
            left: -150px;
            animation: orbFloat1 30s ease-in-out infinite alternate;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb--2
         * 作用：第2个粉色光晕，设置大小、颜色、位置、浮动动画
         */
        .glow-orb--2 {
            width: 500px;
            height: 500px;
            background: #fbc4ab;
            bottom: -150px;
            right: -100px;
            animation: orbFloat2 35s ease-in-out infinite alternate;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb--3
         * 作用：第3个紫色光晕，居中显示、低透明度、浮动动画
         */
        .glow-orb--3 {
            width: 400px;
            height: 400px;
            background: #cdb4db;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 25s ease-in-out infinite alternate;
            opacity: 0.05;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat1
         * 作用：定义第1个光晕的浮动位移动画
         */
        @keyframes orbFloat1 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(120px, 100px) scale(1.15); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat2
         * 作用：定义第2个光晕的浮动位移动画
         */
        @keyframes orbFloat2 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-100px, -80px) scale(1.2); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat3
         * 作用：定义第3个光晕的浮动位移动画
         */
        @keyframes orbFloat3 {
            0% { transform: translate(-50%, -50%) scale(1); }
            100% { transform: translate(-45%, -55%) scale(1.1); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.welcome-wrapper
         * 作用：欢迎卡片外层容器，限制最大宽度、层级置顶
         */
        .welcome-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.welcome-card
         * 作用：欢迎卡片主体，毛玻璃效果、大圆角、阴影、边框、过渡
         */
        .welcome-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(30px) saturate(1.4);
            -webkit-backdrop-filter: blur(30px) saturate(1.4);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            padding: 48px 40px 40px;
            transition: box-shadow 0.4s ease, transform 0.4s ease;
            text-align: center;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.welcome-card:hover
         * 作用：卡片悬浮时上浮、加深阴影
         */
        .welcome-card:hover {
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            transform: translateY(-4px);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.avatar
         * 作用：用户头像圆形图标，渐变背景、居中、呼吸动画
         */
        .avatar {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: #fff;
            box-shadow: 0 12px 40px rgba(160, 196, 255, 0.3);
            animation: avatarPulse 4s ease-in-out infinite;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes avatarPulse
         * 作用：头像呼吸灯阴影动画
         */
        @keyframes avatarPulse {
            0%, 100% { box-shadow: 0 12px 40px rgba(160, 196, 255, 0.3); }
            50% { box-shadow: 0 12px 50px rgba(160, 196, 255, 0.5); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.welcome-title
         * 作用：欢迎主标题，大号加粗、居中、紧凑字间距
         */
        .welcome-title {
            font-size: 30px;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.welcome-subtitle
         * 作用：欢迎副标题，灰色小字、说明文字
         */
        .welcome-subtitle {
            font-size: 16px;
            color: #86868b;
            margin-bottom: 32px;
            font-weight: 400;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-info
         * 作用：用户信息卡片，浅背景、圆角、边框、内边距
         */
        .user-info {
            background: rgba(0, 0, 0, 0.02);
            border-radius: 20px;
            padding: 24px 20px;
            margin-bottom: 32px;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-name
         * 作用：用户名显示，中号加粗、深色文字
         */
        .user-name {
            font-size: 22px;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 8px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-role
         * 作用：用户身份标签，圆角、内边距、小字、粗体
         */
        .user-role {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 24px;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-role--admin
         * 作用：管理员标签，紫色主题、背景、边框
         */
        .user-role--admin {
            background: rgba(168, 85, 247, 0.08);
            color: #7c3aed;
            border: 1px solid rgba(168, 85, 247, 0.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.user-role--user
         * 作用：普通用户标签，蓝色主题、背景、边框
         */
        .user-role--user {
            background: rgba(91, 134, 229, 0.08);
            color: #3b82f6;
            border: 1px solid rgba(91, 134, 229, 0.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-group
         * 作用：按钮组容器，垂直布局、设置间距
         */
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 8px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn
         * 作用：主按钮通用样式，渐变、大圆角、白色文字、阴影、过渡
         */
        .btn {
            display: block;
            width: 100%;
            padding: 16px 24px;
            border: none;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.2px;
            text-decoration: none;
            color: #fff;
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            box-shadow: 0 6px 24px rgba(160, 196, 255, 0.3);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn:hover
         * 作用：主按钮悬浮时上浮、变亮、放大阴影
         */
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 36px rgba(160, 196, 255, 0.4);
            background: linear-gradient(135deg, #b0d4ff, #ffd4bb);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn:active
         * 作用：主按钮点击时复位，形成按压反馈
         */
        .btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(160, 196, 255, 0.2);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn--secondary
         * 作用：次要按钮，浅灰背景、深色文字、无边框渐变
         */
        .btn--secondary {
            background: rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: none;
            color: #1d1d1f;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn--secondary:hover
         * 作用：次要按钮悬浮加深背景、边框
         */
        .btn--secondary:hover {
            background: rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 0, 0, 0.1);
            color: #1d1d1f;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn--danger
         * 作用：危险按钮（退出），红色主题、浅背景
         */
        .btn--danger {
            background: rgba(239, 68, 68, 0.06);
            border: 1px solid rgba(239, 68, 68, 0.1);
            box-shadow: none;
            color: #ef4444;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn--danger:hover
         * 作用：危险按钮悬浮加深背景、变红
         */
        .btn--danger:hover {
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.18);
            color: #dc2626;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.08);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.action-row
         * 作用：底部按钮行，弹性布局、平分宽度、设置间距
         */
        .action-row {
            display: flex;
            gap: 14px;
            margin-top: 16px;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.action-row .btn
         * 作用：底部按钮缩小尺寸、自适应宽度
         */
        .action-row .btn {
            flex: 1;
            padding: 14px 12px;
            font-size: 15px;
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：手机端≤480px，缩小卡片、文字、按钮尺寸
         */
        @media (max-width: 480px) {
            .welcome-card {
                padding: 36px 28px 32px;
                border-radius: 24px;
            }
            .welcome-title {
                font-size: 26px;
            }
            .avatar {
                width: 72px;
                height: 72px;
                font-size: 32px;
            }
            .user-name {
                font-size: 20px;
            }
            .btn {
                padding: 15px 18px;
                font-size: 16px;
            }
            .action-row {
                flex-direction: column;
                gap: 12px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px，进一步压缩所有尺寸
         */
        @media (max-width: 360px) {
            .welcome-card {
                padding: 28px 20px 24px;
            }
            .welcome-title {
                font-size: 22px;
            }
            .avatar {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }
            .btn {
                font-size: 15px;
                padding: 14px 16px;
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

<div class="glow-orb glow-orb--1"></div>
<div class="glow-orb glow-orb--2"></div>
<div class="glow-orb glow-orb--3"></div>

<div class="welcome-wrapper">
    <div class="welcome-card">
        <div class="avatar">👤</div>

        <h1 class="welcome-title">欢迎回来</h1>
        <p class="welcome-subtitle">今天也要元气满满哦 ✨</p>

        <div class="user-info">
            <div class="user-name">
                <?php echo test_input($_SESSION['name']); ?>
            </div>
            <?php if ($admin): ?>
                <span class="user-role user-role--admin">🔒 管理员</span>
            <?php else: ?>
                <span class="user-role user-role--user">👤 普通用户</span>
            <?php endif; ?>
        </div>

        <?php if ($admin): ?>
            <button class="btn" onclick="window.location.href='admin.php'">⚙️ 进入管理员界面</button>
        <?php else: ?>
            <button class="btn" onclick="window.location.href='lyb.php'">💬 进入留言板</button>
        <?php endif; ?>

        <div class="action-row">
            <form method="GET" action="new_password.php" style="flex:1;">
                <button type="submit" class="btn btn--secondary">🔑 密码重置</button>
            </form>
            <button class="btn btn--danger" onclick="window.location.href='logout.php'">🚪 退出登录</button>
        </div>
    </div>
</div>

</body>
</html>