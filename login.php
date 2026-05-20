<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = test_input(isset($_POST["name"]) ? $_POST["name"] : "");
    $password = test_input(isset($_POST["password"]) ? $_POST["password"] : "");

    $sql = "SELECT * FROM user WHERE username = :username";
    $x = $pdo->prepare($sql);
    $x->execute([":username" => $username]);
    if ($x->rowCount() > 0) {
        $row = $x->fetch();
        $hash = $row['pwd'];
        $y = password_verify($password, $hash);
        if ($y) {
            if (!empty($username) || !empty($password)) {
                $_SESSION['name'] = $username;
                header('Location: welcom.php');
                exit();
            }
        } else {
            echo '<div class="error-msg">密码错误</div>';
        }
    } else {
        echo '<div class="error-msg">用户名不存在</div>';
    }
}

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>用户登录</title>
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
         * 作用：设置页面整体居中、背景、字体、最小高度、基础样式
         */
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 20px;
            position: relative;
            color: #262626;
            overflow: hidden;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.bg-gradient
         * 作用：设置全屏渐变背景，固定定位、层级置底、绑定流动动画
         */
        .bg-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af, #515bd4);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            opacity: 0.08;
            pointer-events: none;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes gradientShift
         * 作用：定义背景渐变缓慢位移的流动动画
         */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.glow-orb
         * 作用：设置浮动光晕基础样式：圆形、模糊、透明、浮动动画
         */
        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            pointer-events: none;
            z-index: 0;
            animation: floatOrb 20s infinite alternate ease-in-out;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.glow-orb:nth-child(2)
         * 作用：选中第1个光晕，单独设置大小、颜色、位置
         */
        .glow-orb:nth-child(2) {
            width: 500px;
            height: 500px;
            background: #f58529;
            top: -150px;
            left: -100px;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.glow-orb:nth-child(3)
         * 作用：选中第2个光晕，单独设置大小、颜色、位置、动画时长
         */
        .glow-orb:nth-child(3) {
            width: 400px;
            height: 400px;
            background: #dd2a7b;
            bottom: -100px;
            right: -80px;
            animation-duration: 25s;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.glow-orb:nth-child(4)
         * 作用：选中第3个光晕，单独设置大小、颜色、位置、动画时长
         */
        .glow-orb:nth-child(4) {
            width: 300px;
            height: 300px;
            background: #8134af;
            top: 40%;
            left: 60%;
            animation-duration: 30s;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes floatOrb
         * 作用：定义光晕缓慢浮动+缩放的呼吸动画
         */
        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(60px, 40px) scale(1.2); }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.login-wrapper
         * 作用：登录卡片外层容器，限制最大宽度、层级置顶
         */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.login-box
         * 作用：登录卡片主体，毛玻璃效果、圆角、阴影、边框、过渡动画
         */
        .login-box {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(40px) saturate(1.8);
            -webkit-backdrop-filter: blur(40px) saturate(1.8);
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
            padding: 48px 40px 40px;
            transition: box-shadow 0.4s ease, transform 0.4s ease;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.login-box:hover
         * 作用：登录卡片悬浮时上浮、加深阴影
         */
        .login-box:hover {
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.8) inset;
            transform: translateY(-4px);
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.login-box h2
         * 作用：设置登录标题样式：渐变文字、居中、间距
         */
        .login-box h2 {
            text-align: center;
            margin-bottom: 36px;
            font-size: 28px;
            font-weight: 700;
            color: #1d1d1f;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：.login-box h2::after
         * 作用：在标题下方生成渐变装饰横线
         */
        .login-box h2::after {
            content: '';
            display: block;
            width: 56px;
            height: 4px;
            background: linear-gradient(90deg, #f58529, #dd2a7b, #8134af);
            margin: 14px auto 0;
            border-radius: 4px;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.input-group
         * 作用：输入框容器，相对定位，为浮动标签提供基准
         */
        .input-group {
            position: relative;
            margin-bottom: 28px;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.input-group input
         * 作用：设置输入框样式：宽度、内边距、背景、边框、圆角
         */
        .input-group input {
            width: 100%;
            padding: 22px 18px 10px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            outline: none;
            color: #1d1d1f;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.input-group input:focus
         * 作用：输入框聚焦时高亮、变亮、加阴影
         */
        .input-group input:focus {
            border-color: #a8a8a8;
            box-shadow: 0 0 0 4px rgba(0, 149, 246, 0.08);
            background: rgba(255, 255, 255, 0.9);
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.input-group label
         * 作用：设置浮动标签默认样式：居中、灰色、禁止鼠标事件
         */
        .input-group label {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #8e8e8e;
            font-size: 15px;
            font-weight: 400;
            pointer-events: none;
            transition: all 0.3s ease;
            background: transparent;
            padding: 0 6px;
        }

        /*
         * 选择器类型：组合伪类选择器
         * 选择器：.input-group input:focus ~ label / input:not(:placeholder-shown) ~ label
         * 作用：输入框聚焦/有内容时，标签上浮、缩小、变蓝
         */
        .input-group input:focus ~ label,
        .input-group input:not(:placeholder-shown) ~ label {
            top: 10px;
            transform: translateY(0);
            font-size: 12px;
            color: #0095f6;
            background: linear-gradient(180deg, transparent 40%, rgba(255,255,255,0.9) 40%);
            padding: 0 8px;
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
         * 选择器：.btn-login
         * 作用：登录主按钮，渐变背景、大圆角、白色文字、阴影、过渡
         */
        .btn-login {
            position: relative;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af);
            border: none;
            border-radius: 16px;
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
            letter-spacing: 0.5px;
            overflow: hidden;
            box-shadow: 0 6px 24px rgba(221, 42, 123, 0.25);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-login:hover
         * 作用：登录按钮悬浮时上浮、放大阴影
         */
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 40px rgba(221, 42, 123, 0.35);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-login:active
         * 作用：登录按钮点击时复位，形成按压反馈
         */
        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(221, 42, 123, 0.15);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-login .ripple
         * 作用：按钮点击波纹元素，圆形、透明、缩放动画
         */
        .btn-login .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: rippleAnim 0.6s ease-out;
            pointer-events: none;
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes rippleAnim
         * 作用：定义按钮波纹扩散消失动画
         */
        @keyframes rippleAnim {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.btn-group
         * 作用：注册/重置按钮组，弹性布局、平分宽度、设置间距
         */
        .btn-group {
            display: flex;
            gap: 14px;
            margin-top: 28px;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.btn-group form
         * 作用：按钮组内表单弹性平分宽度
         */
        .btn-group form {
            flex: 1;
            display: flex;
        }

        /*
         * 选择器类型：后代选择器
         * 选择器：.btn-group button
         * 作用：次要按钮样式：白底、灰字、圆角、边框、过渡
         */
        .btn-group button {
            flex: 1;
            padding: 12px 10px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            background: rgba(255, 255, 255, 0.5);
            color: #8e8e8e;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            backdrop-filter: blur(10px);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-group button:hover
         * 作用：次要按钮悬浮时变白、加深边框、上浮
         */
        .btn-group button:hover {
            background: rgba(255, 255, 255, 0.9);
            border-color: rgba(0, 0, 0, 0.1);
            color: #1d1d1f;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.btn-group button:active
         * 作用：次要按钮点击复位
         */
        .btn-group button:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.error-msg
         * 作用：错误提示框，红色文字、浅红背景、圆角、抖动动画
         */
        .error-msg {
            color: #ed4956;
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            background: rgba(237, 73, 86, 0.08);
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid rgba(237, 73, 86, 0.15);
            animation: shake 0.4s ease;
            backdrop-filter: blur(10px);
        }

        /*
         * 选择器类型：关键帧动画
         * 选择器：@keyframes shake
         * 作用：定义错误提示抖动动画
         */
        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20% { transform: translateX(-8px); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-5px); }
            80% { transform: translateX(5px); }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：手机端≤480px，缩小卡片、文字、按钮尺寸
         */
        @media (max-width: 480px) {
            .login-box {
                padding: 36px 28px 32px;
                border-radius: 24px;
            }
            .login-box h2 {
                font-size: 24px;
                margin-bottom: 30px;
            }
            .input-group input {
                padding: 20px 16px 8px;
                font-size: 15px;
            }
            .btn-login {
                padding: 14px;
                font-size: 16px;
            }
            .btn-group {
                flex-direction: column;
                gap: 12px;
            }
            .btn-group button {
                padding: 14px;
                font-size: 15px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px，进一步压缩尺寸
         */
        @media (max-width: 360px) {
            .login-box {
                padding: 28px 20px 24px;
            }
            .login-box h2 {
                font-size: 20px;
            }
            .input-group input {
                padding: 18px 14px 6px;
                font-size: 14px;
            }
            .btn-login {
                font-size: 15px;
                padding: 13px;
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
         * 选择器：::-webkit-scrollbar-thumb
         * 作用：设置滚动条滑块颜色、圆角
         */
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.08); border-radius: 10px; }
    </style>
</head>
<body>

<div class="bg-gradient"></div>
<div class="glow-orb"></div>
<div class="glow-orb"></div>
<div class="glow-orb"></div>

<div class="login-wrapper">
    <div class="login-box" id="loginCard">
        <h2>✦ 用户登录</h2>

        <form method="post" action="<?php echo test_input($_SERVER["PHP_SELF"]); ?>">
            <div class="input-group">
                <input type="text" name="name" placeholder="用户名" required value="<?php echo test_input(isset($_SESSION['name']) ? $_SESSION['name'] : ''); ?>">
                <label>用户名</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="密码" required value="<?php echo test_input(isset($_SESSION['password']) ? $_SESSION['password'] : '' ); ?>">
                <label>密码</label>
            </div>

            <button type="submit" class="btn-login" id="loginBtn"><span>立即登录</span></button>
        </form>

        <div class="btn-group">
            <form method="post" action="zhuce.php">
                <button type="submit">用户注册</button>
            </form>
            <form method="GET" action="yanzheng.php">
                <button type="submit">密码重置</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.btn-login').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });
</script>
</body>
</html>