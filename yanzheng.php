<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

$error='';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = test_input(isset($_POST["name"]) ? $_POST["name"] : "");
    $email = test_input(isset($_POST["email"]) ? $_POST["email"] : "");
    $sql = "SELECT * FROM user WHERE email = :email AND username = :username  ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":username" => $name, ":email" => $email]);
    if($stmt->rowCount() > 0){
        $_SESSION["reset_user"]= $name;
        header("Location:chongzhi.php");
        exit;
    }else{
        $error='验证失败，邮箱不正确';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>验证身份</title>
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
         * 作用：背景光晕基础样式：圆形、模糊、透明、不影响鼠标交互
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
         * 作用：定义第1个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat1 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(120px, 100px) scale(1.15); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat2
         * 作用：定义第2个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat2 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-100px, -80px) scale(1.2); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat3
         * 作用：定义第3个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat3 {
            0% { transform: translate(-50%, -50%) scale(1); }
            100% { transform: translate(-45%, -55%) scale(1.1); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.verify-wrapper
         * 作用：验证卡片外层容器，限制最大宽度、层级置顶
         */
        .verify-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.verify-card
         * 作用：验证卡片主体，毛玻璃效果、大圆角、阴影、边框、过渡动画
         */
        .verify-card {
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
         * 选择器：.verify-card:hover
         * 作用：卡片悬浮时上浮、加深阴影，增强层次感
         */
        .verify-card:hover {
            box-shadow: 0 35px 80px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            transform: translateY(-4px);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.verify-title
         * 作用：验证页主标题，大号加粗、居中、紧凑字间距
         */
        .verify-title {
            font-size: 26px;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.verify-subtitle
         * 作用：验证页副标题，灰色小字、说明性文字
         */
        .verify-subtitle {
            font-size: 14px;
            color: #86868b;
            margin-bottom: 32px;
            line-height: 1.5;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.input-group
         * 作用：输入框容器，相对定位，为浮动标签提供基准
         */
        .input-group {
            position: relative;
            margin-bottom: 24px;
            text-align: left;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.input-group input
         * 作用：输入框样式，宽度、内边距、背景、边框、圆角、过渡
         */
        .input-group input {
            width: 100%;
            padding: 20px 16px 8px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 14px;
            outline: none;
            color: #1d1d1f;
            font-size: 15px;
            transition: all 0.3s ease;
            caret-color: #a0c4ff;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.input-group input:focus
         * 作用：输入框聚焦时高亮、变色、加发光阴影
         */
        .input-group input:focus {
            border-color: #a0c4ff;
            box-shadow: 0 0 0 3px rgba(160, 196, 255, 0.15);
            background: rgba(255, 255, 255, 0.8);
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.input-group label
         * 作用：浮动标签默认样式，垂直居中、灰色、禁止鼠标事件
         */
        .input-group label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #86868b;
            font-size: 14px;
            font-weight: 400;
            pointer-events: none;
            transition: all 0.3s ease;
            background: transparent;
            padding: 0 4px;
        }

        /*
         * 选择器类型：组合伪类选择器
         * 选择器：.input-group input:focus ~ label / input:not(:placeholder-shown) ~ label
         * 作用：输入框聚焦/有内容时，标签上浮、缩小、变色
         */
        .input-group input:focus ~ label,
        .input-group input:not(:placeholder-shown) ~ label {
            top: 8px;
            transform: translateY(0);
            font-size: 11px;
            color: #a0c4ff;
            background: linear-gradient(180deg, transparent 40%, #fff 40%);
            padding: 0 6px;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：.input-group input::placeholder
         * 作用：隐藏输入框原生占位文字，使用浮动标签
         */
        .input-group input::placeholder {
            color: transparent;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-verify
         * 作用：验证按钮，渐变背景、大圆角、白色文字、阴影、过渡动画
         */
        .btn-verify {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            border: none;
            border-radius: 14px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 20px rgba(160, 196, 255, 0.3);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-verify:hover
         * 作用：验证按钮悬浮时上浮、变亮、放大阴影
         */
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(160, 196, 255, 0.4);
            background: linear-gradient(135deg, #b0d4ff, #ffd4bb);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-verify:active
         * 作用：验证按钮点击时复位，形成按压反馈
         */
        .btn-verify:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(160, 196, 255, 0.2);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.error-msg
         * 作用：错误提示框，红色文字、浅红背景、圆角、抖动动画
         */
        .error-msg {
            color: #ef4444;
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            background: rgba(239, 68, 68, 0.06);
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.1);
            backdrop-filter: blur(8px);
            animation: shake 0.4s ease;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes shake
         * 作用：错误提示抖动动画
         */
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            40% { transform: translateX(6px); }
            60% { transform: translateX(-4px); }
            80% { transform: translateX(4px); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.back-link
         * 作用：返回登录链接，灰色小字、过渡动画
         */
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #86868b;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.back-link:hover
         * 作用：返回链接悬浮时变黑，增强交互
         */
        .back-link:hover {
            color: #1d1d1f;
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：手机端≤480px，缩小卡片、输入框、按钮尺寸
         */
        @media (max-width: 480px) {
            .verify-card {
                padding: 32px 24px 28px;
                border-radius: 20px;
            }
            .verify-title {
                font-size: 22px;
            }
            .input-group input {
                padding: 18px 14px 6px;
                font-size: 14px;
            }
            .btn-verify {
                padding: 13px;
                font-size: 15px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px，进一步压缩所有元素尺寸
         */
        @media (max-width: 360px) {
            .verify-card {
                padding: 24px 16px 20px;
            }
            .verify-title {
                font-size: 20px;
            }
            .input-group input {
                padding: 16px 12px 4px;
                font-size: 13px;
            }
            .btn-verify {
                font-size: 14px;
                padding: 12px;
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

<div class="verify-wrapper">
    <div class="verify-card">
        <h1 class="verify-title">🔐 验证身份</h1>
        <p class="verify-subtitle">请输入您的用户名和注册邮箱<br>以验证身份并重置密码</p>

        <form method="post" action="">
            <div class="input-group">
                <input type="text" name="name" id="name" placeholder="用户名" required>
                <label for="name">用户名</label>
            </div>

            <div class="input-group">
                <input type="email" name="email" id="email" placeholder="邮箱" required>
                <label for="email">邮箱</label>
            </div>

            <button type="submit" class="btn-verify">验证身份</button>
        </form>

        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <a href="login.php" class="back-link">← 返回登录</a>
    </div>
</div>

</body>
</html>