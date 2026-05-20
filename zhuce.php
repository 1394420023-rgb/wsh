<?php
session_start();
require("test_input.php");
include("pdo_connect.php");

$error_msg = ''; // 统一错误信息变量

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = test_input(isset($_POST["name"]) ? $_POST["name"] : "");
    $pwd = test_input(isset($_POST["password"]) ? $_POST["password"] : "");
    $repwd = test_input(isset($_POST["repwd"]) ? $_POST["repwd"] : "");
    $email = test_input(isset($_POST["email"]) ? $_POST["email"] : "");
    $pwd_type = '/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/';

    if(!preg_match($pwd_type, $pwd)){
        $error_msg = '密码至少8位，且必须包含字母与数字';
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = '邮箱格式错误';
    }elseif ($pwd != $repwd){
        $error_msg = '两次密码不一致';
    }else{
        $sql = "SELECT * FROM user WHERE username = :username AND email = :email";
        $x = $pdo->prepare($sql);
        $x->execute([":username" => $name, ":email" => $email]);
        if($x->rowCount() > 0){
            $error_msg = '用户及邮箱已注册';
        }else{
            $pwdhash = password_hash($pwd, PASSWORD_DEFAULT);
            $sql = 'INSERT INTO user (username, pwd, email) VALUES (:username, :password, :email)';
            $x = $pdo->prepare($sql);
            $x->execute([":username" => $name, ":password" => $pwdhash, ":email" => $email]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cn">
<head>
    <title>注册页面</title>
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
            justify-content: center;
            align-items: center;
            background: #f5f5f7;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
            color: #1d1d1f;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb
         * 作用：背景光晕基础样式：圆形、模糊、透明、不影响鼠标交互
         */
        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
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
            width: 350px;
            height: 350px;
            background: #cdb4db;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 25s ease-in-out infinite alternate;
            opacity: 0.04;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat1
         * 作用：定义第1个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat1 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(120px, 100px) scale(1.3); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat2
         * 作用：定义第2个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat2 {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-100px, -80px) scale(1.4); }
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes orbFloat3
         * 作用：定义第3个光晕缓慢浮动+缩放动画
         */
        @keyframes orbFloat3 {
            0% { transform: translate(-50%, -50%) scale(1); }
            100% { transform: translate(-40%, -60%) scale(1.2); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.register-card
         * 作用：注册卡片主体，毛玻璃效果、大圆角、阴影、边框、过渡动画
         */
        .register-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(40px) saturate(1.4);
            -webkit-backdrop-filter: blur(40px) saturate(1.4);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            padding: 48px 40px 40px;
            transition: box-shadow 0.4s ease, transform 0.4s ease;
            text-align: left;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.register-card:hover
         * 作用：卡片悬浮时上浮、加深阴影
         */
        .register-card:hover {
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            transform: translateY(-2px);
        }

        /*
         * 选择器类型：伪元素
         * 选择器：.register-card::before
         * 作用：卡片主标题，大号加粗、居中显示
         */
        .register-card::before {
            content: "✨ 创建账号";
            display: block;
            font-size: 28px;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
            text-align: center;
        }

        /*
         * 选择器类型：伪元素
         * 选择器：.register-card::after
         * 作用：卡片副标题，灰色小字、居中说明
         */
        .register-card::after {
            content: "加入我们，开启全新体验";
            display: block;
            font-size: 14px;
            color: #86868b;
            margin-bottom: 36px;
            line-height: 1.6;
            text-align: center;
            font-weight: 400;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：label
         * 作用：输入框标签，灰色小字、设置间距
         */
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #86868b;
            margin-bottom: 6px;
            margin-top: 22px;
            letter-spacing: 0.3px;
            transition: color 0.3s ease;
        }
        label:first-of-type { margin-top: 0; }

        /*
         * 选择器类型：属性选择器
         * 选择器：input[type="text"],input[type="password"],input[type="email"]
         * 作用：统一所有输入框样式：宽度、内边距、背景、边框、圆角
         */
        input[type="text"],
        input[type="password"],
        input[type="email"] {
            width: 100%;
            padding: 18px 20px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            outline: none;
            color: #1d1d1f;
            font-size: 15px;
            transition: all 0.3s ease;
            caret-color: #a0c4ff;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：input:focus
         * 作用：输入框聚焦高亮：变色、加发光阴影
         */
        input:focus {
            border-color: #a0c4ff;
            box-shadow: 0 0 0 4px rgba(160, 196, 255, 0.12);
            background: rgba(255, 255, 255, 0.9);
        }

        /*
         * 选择器类型：伪元素
         * 选择器：input::placeholder
         * 作用：输入框占位文字浅灰色显示
         */
        input::placeholder {
            color: rgba(0, 0, 0, 0.15);
            font-weight: 400;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：button
         * 作用：按钮通用基础样式：宽度、内边距、圆角、过渡
         */
        button {
            width: 100%;
            padding: 16px 20px;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            margin-top: 28px;
            position: relative;
            overflow: hidden;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.register-card button[type="submit"]
         * 作用：注册提交按钮，渐变背景、白色文字、阴影
         */
        .register-card button[type="submit"] {
            background: linear-gradient(135deg, #a0c4ff, #fbc4ab);
            color: #fff;
            box-shadow: 0 4px 20px rgba(160, 196, 255, 0.3);
        }

        /*
         * 选择器类型：伪元素
         * 选择器：.register-card button[type="submit"]::before
         * 作用：按钮悬浮光效动画
         */
        .register-card button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }
        .register-card button[type="submit"]:hover::before { left: 100%; }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.register-card button[type="submit"]:hover
         * 作用：按钮悬浮上浮、变亮、放大阴影
         */
        .register-card button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(160, 196, 255, 0.4);
            background: linear-gradient(135deg, #b0d4ff, #ffd4bb);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.register-card button[type="submit"]:active
         * 作用：按钮点击复位、轻微缩小
         */
        .register-card button[type="submit"]:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 2px 10px rgba(160, 196, 255, 0.2);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.back-btn
         * 作用：返回登录按钮，浅灰背景、次要按钮样式
         */
        .back-btn {
            width: 100%;
            max-width: 440px;
            margin-top: 24px;
            padding: 14px 20px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            color: #86868b;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            backdrop-filter: blur(5px);
            box-shadow: none;
        }
        .back-btn:hover {
            background: rgba(0, 0, 0, 0.04);
            border-color: rgba(0, 0, 0, 0.1);
            color: #1d1d1f;
            transform: translateY(-1px);
        }
        .back-btn:active { transform: translateY(0) scale(0.98); }

        /*
         * 选择器类型：类选择器
         * 选择器：.error-message
         * 作用：错误提示框，红色文字、抖动动画
         */
        .error-message {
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
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：手机端自适应，缩小卡片、文字、按钮尺寸
         */
        @media (max-width: 480px) {
            .register-card {
                padding: 36px 28px 32px;
                border-radius: 24px;
            }
            input { padding: 16px 18px; font-size: 14px; }
            button { padding: 14px; font-size: 15px; }
            label { font-size: 12px; margin-top: 18px; }
            .register-card::before { font-size: 24px; }
            .register-card::after { font-size: 13px; margin-bottom: 28px; }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机进一步压缩尺寸
         */
        @media (max-width: 360px) {
            .register-card { padding: 28px 20px 24px; }
            input { padding: 14px 16px; font-size: 13px; }
            button { font-size: 14px; padding: 12px; }
            .register-card::before { font-size: 22px; }
            .register-card::after { font-size: 12px; margin-bottom: 24px; }
        }

        /*
         * 选择器类型：伪元素滚动条
         * 选择器：::-webkit-scrollbar
         * 作用：自定义极简滚动条
         */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.06); border-radius: 10px; }
    </style>
</head>
<body>

<!-- 背景光晕 -->
<div class="glow-orb glow-orb--1"></div>
<div class="glow-orb glow-orb--2"></div>
<div class="glow-orb glow-orb--3"></div>

<!-- 注册卡片 -->
<div class="register-card">
    <form method="post" action="">
        <label for="name">注册用户名</label>
        <input type="text" name="name" id="name" required>

        <label for="password">密码</label>
        <input type="password" name="password" id="password" required>

        <label for="repwd">确认注册密码</label>
        <input type="password" name="repwd" id="repwd" required>

        <label for="email">输入注册邮箱</label>
        <input type="email" name="email" id="email" required>

        <button type="submit">完成注册</button>
    </form>

    <!-- 错误提示 -->
    <?php if(!empty($error_msg)): ?>
        <div class="error-message"><?php echo $error_msg; ?></div>
    <?php endif; ?>
</div>

<!-- 返回登录 -->
<button class="back-btn" onclick="location.href='login.php'">返回登录</button>

</body>
</html>