<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

if(!isset($_SESSION['reset_user'])){
    header('Location:chongzhi.php');
    exit;
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $pwd =  test_input($_POST["pwd"] ?? '');
    $repwd = test_input($_POST["repwd"] ?? '');
    $pwd_pattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/";
    if(!preg_match($pwd_pattern, $pwd)){
        echo '密码强度不够，请输入八位数密码，且必须包含字母';
    }elseif($pwd != $repwd){
        echo '两次密码不一致';
    }else{
        $password = password_hash($repwd, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET pwd = :pwd WHERE username = :user";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':pwd'=>$password, ':user'=>$_SESSION['reset_user'] ]);
        session_destroy();
        header('Location:login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <title>重置密码</title>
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
         * 作用：设置页面整体字体、背景、居中布局、最小高度
         */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'PingFang SC', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：form
         * 作用：设置表单卡片样式：背景、圆角、内边距、阴影、边框、过渡
         */
        form {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 36px 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            border: 1px solid #efefef;
            transition: box-shadow 0.3s ease;
            position: relative;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:hover
         * 作用：表单悬浮时加深阴影
         */
        form:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.12);
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：form::before
         * 作用：在表单内部最前插入标题文字“重置密码”
         */
        form::before {
            content: '重置密码';
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: #262626;
            text-align: center;
            margin-bottom: 28px;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：form::after
         * 作用：在标题下方生成渐变装饰小横线
         */
        form::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 36px;
            height: 3px;
            background: linear-gradient(90deg, #f58529, #dd2a7b, #8134af);
            border-radius: 4px;
        }

        /*
         * 选择器类型：属性选择器
         * 选择器：input[type="password"]
         * 作用：设置密码输入框样式：宽度、内边距、边框、背景、圆角
         */
        input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 16px;
            border: 1px solid #dbdbdb;
            border-radius: 12px;
            font-size: 15px;
            color: #262626;
            background: #fafafa;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        /*
         * 选择器类型：属性+伪类选择器
         * 选择器：input[type="password"]:focus
         * 作用：密码框获得焦点时，改变边框、阴影、背景
         */
        input[type="password"]:focus {
            border-color: #a8a8a8;
            box-shadow: 0 0 0 3px rgba(0,149,246,0.1);
            background: #ffffff;
        }

        /*
         * 选择器类型：属性+伪元素选择器
         * 选择器：input[type="password"]::placeholder
         * 作用：设置输入框占位文字颜色
         */
        input[type="password"]::placeholder {
            color: #8e8e8e;
            font-weight: 400;
        }

        /*
         * 选择器类型：属性选择器
         * 选择器：button[type="submit"]
         * 作用：设置提交按钮样式：渐变、颜色、大小、圆角、阴影
         */
        button[type="submit"] {
            width: 100%;
            padding: 14px 0;
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 12px rgba(221,42,123,0.25);
            margin-top: 8px;
        }

        /*
         * 选择器类型：属性+伪类选择器
         * 选择器：button[type="submit"]:hover
         * 作用：按钮悬浮时轻微上移、阴影放大
         */
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(221,42,123,0.35);
        }

        /*
         * 选择器类型：属性+伪类选择器
         * 选择器：button[type="submit"]:active
         * 作用：按钮点击时回到原位，形成按压反馈
         */
        button[type="submit"]:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：否定伪类+子代选择器
         * 选择器：body > :not(form)
         * 作用：设置页面提示消息样式：卡片、红色文字、居中、边框
         */
        body > :not(form) {
            background: #ffffff;
            border: 1px solid #efefef;
            border-radius: 12px;
            padding: 12px 20px;
            margin-bottom: 16px;
            font-size: 14px;
            color: #ed4956;
            text-align: center;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：手机端≤480px时，缩小表单、文字、按钮尺寸
         */
        @media (max-width: 480px) {
            form {
                padding: 28px 20px 24px;
            }
            form::before {
                font-size: 20px;
                margin-bottom: 20px;
            }
            input[type="password"] {
                padding: 12px 14px;
                font-size: 14px;
            }
            button[type="submit"] {
                padding: 12px 0;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
<form method="post">
    <input type="password" name="pwd" placeholder="新密码" required>
    <input type="password" name="repwd" placeholder="确认新密码" required>
    <button type="submit" onclick="return confirm('确认重置密码？')">立即重置</button>
</form>
</body>
</html>