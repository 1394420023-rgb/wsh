<?php
session_start();
require_once "test_input.php";
include("pdo_connect.php");

if(!isset($_SESSION['name'])){
    header('Location:login.php');
    exit;
}
$x='';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $oldpwd = test_input(isset($_POST["oldpwd"]) ? $_POST["oldpwd"] : "");
    $newpwd = test_input(isset($_POST["newpwd"]) ? $_POST["newpwd"] : "");
    $repwd = test_input(isset($_POST["repwd"]) ? $_POST["repwd"] : "");

    $user = $_SESSION['name'];
    $pwd_pattern = "/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/";

    if($newpwd !== $repwd){
        $x= '两次密码需一致';
    }elseif(!preg_match($pwd_pattern, $newpwd)){
        $x = '密码格式错误：必须字母+数字，至少8位';
    }else{
        $sql='SELECT pwd FROM user WHERE username = :username' ;
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username'=>$user]);
        $row = $stmt->fetch();
        if($row && password_verify($oldpwd, $row['pwd'])){
            $new_hash = password_hash($newpwd, PASSWORD_DEFAULT);
            $sql='UPDATE user SET pwd = :new_hash WHERE username = :username';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':new_hash'=>$new_hash,':username'=>$user]);
            $x='密码修改成功';
        }else{
            $x='旧密码错误，修改失败';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>重置密码</title>
    <style>
        /*
         * 选择器类型：通配符选择器
         * 选择器：*
         * 作用：匹配页面所有元素，清除默认内外边距，统一盒模型为border-box
         */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：body
         * 作用：设置页面整体布局、背景、字体、居中、最小占满一屏
         */
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 20px;
            position: relative;
            color: #262626;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.bg-deco
         * 作用：背景装饰容器，全屏固定定位，层级置底，不阻挡鼠标点击
         */
        .bg-deco {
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
         * 选择器：.bg-deco span
         * 作用：匹配bg-deco下所有span，统一设为圆形半透明装饰圆点
         */
        .bg-deco span {
            position: absolute;
            border-radius: 50%;
            opacity: 0.06;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-deco span:nth-child(1)
         * 作用：选中父元素里第1个span，单独定义大小、背景、定位
         */
        .bg-deco span:nth-child(1) {
            width: 400px;
            height: 400px;
            background: #f58529;
            top: -100px;
            right: -100px;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-deco span:nth-child(2)
         * 作用：选中父元素里第2个span，单独定义大小、背景、定位
         */
        .bg-deco span:nth-child(2) {
            width: 300px;
            height: 300px;
            background: #dd2a7b;
            bottom: -80px;
            left: -80px;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：.bg-deco span:nth-child(3)
         * 作用：选中父元素里第3个span，单独定义大小、背景、定位
         */
        .bg-deco span:nth-child(3) {
            width: 200px;
            height: 200px;
            background: #8134af;
            top: 40%;
            left: 10%;
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：form:first-of-type
         * 作用：选中页面第一个表单，作为修改密码的主卡片容器
         */
        form:first-of-type {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #efefef;
            padding: 40px 36px 36px;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
            margin-bottom: 16px;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:first-of-type:hover
         * 作用：鼠标悬浮在第一个表单时，上浮并加深阴影
         */
        form:first-of-type:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：form:first-of-type::before
         * 作用：在第一个表单内部最前方插入标题文字
         */
        form:first-of-type::before {
            content: "🔐 重置密码";
            display: block;
            font-size: 24px;
            font-weight: 700;
            color: #262626;
            margin-bottom: 4px;
            text-align: center;
            letter-spacing: -0.5px;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：form:first-of-type::after
         * 作用：在第一个表单标题下方插入辅助说明文字
         */
        form:first-of-type::after {
            content: "请填写以下信息修改密码";
            display: block;
            font-size: 14px;
            color: #8e8e8e;
            margin-bottom: 28px;
            text-align: center;
            font-weight: 400;
        }

        /*
         * 选择器类型：类选择器
         * 选择器：.input-group
         * 作用：包裹input和label的容器，用来做相对定位实现浮动标签
         */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        /*
         * 选择器类型：后代标签选择器
         * 选择器：.input-group input
         * 作用：匹配input-group内部的输入框，统一样式
         */
        .input-group input {
            width: 100%;
            padding: 20px 16px 8px;
            background: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 14px;
            outline: none;
            color: #262626;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：.input-group input:focus
         * 作用：输入框获得焦点时，改变边框、背景、加外发光
         */
        .input-group input:focus {
            border-color: #a8a8a8;
            box-shadow: 0 0 0 3px rgba(0,149,246,0.1);
            background: #ffffff;
        }

        /*
         * 选择器类型：后代标签选择器
         * 选择器：.input-group label
         * 作用：设置浮动标签默认居中灰色样式，禁止鼠标事件
         */
        .input-group label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8e8e8e;
            font-size: 14px;
            font-weight: 400;
            pointer-events: none;
            transition: all 0.3s ease;
            background: transparent;
            padding: 0 4px;
        }

        /*
         * 选择器类型：组合伪类选择器
         * 选择器：.input-group input:focus ~ label  /  input:not(:placeholder-shown) ~ label
         * 作用：输入框聚焦或有内容时，标签上浮、变小、变蓝
         */
        .input-group input:focus ~ label,
        .input-group input:not(:placeholder-shown) ~ label {
            top: 8px;
            transform: translateY(0);
            font-size: 11px;
            color: #0095f6;
            background: linear-gradient(180deg, transparent 40%, #ffffff 40%);
            padding: 0 6px;
        }

        /*
         * 选择器类型：伪元素选择器
         * 选择器：.input-group input::placeholder
         * 作用：隐藏原生占位文字，只用浮动标签
         */
        .input-group input::placeholder {
            color: transparent;
        }

        /*
         * 选择器类型：属性+伪类选择器
         * 选择器：form:first-of-type button[type="submit"]
         * 作用：匹配第一个表单里的提交按钮，设置渐变、圆角、阴影
         */
        form:first-of-type button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f58529, #dd2a7b, #8134af);
            border: none;
            border-radius: 14px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 12px rgba(221,42,123,0.2);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:first-of-type button[type="submit"]:hover
         * 作用：提交按钮悬浮时轻微上浮，放大阴影
         */
        form:first-of-type button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(221,42,123,0.3);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:first-of-type button[type="submit"]:active
         * 作用：提交按钮点击时回归原位，模拟按压
         */
        form:first-of-type button[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(221,42,123,0.15);
        }

        /*
         * 选择器类型：标签选择器
         * 选择器：p
         * 作用：统一设置提示信息文字块的卡片样式、居中、边距
         */
        p {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #efefef;
            padding: 14px 20px;
            margin-bottom: 12px;
            color: #262626;
            font-size: 14px;
            line-height: 1.6;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }

        /*
         * 选择器类型：包含匹配伪类（非标准但浏览器兼容）
         * 选择器：p:contains("成功")
         * 作用：文字含“成功”的p标签自动变绿色主题
         */
        p:contains("成功") {
            color: #2ecc71;
            background: rgba(46,204,113,0.06);
            border-color: rgba(46,204,113,0.12);
        }

        /*
         * 选择器类型：包含匹配伪类
         * 选择器：p:contains("失败")
         * 作用：文字含“失败”的p标签自动变红色主题
         */
        p:contains("失败") {
            color: #ed4956;
            background: rgba(237,73,86,0.06);
            border-color: rgba(237,73,86,0.12);
        }

        /*
         * 选择器类型：结构伪类选择器
         * 选择器：form:last-of-type
         * 作用：选中页面最后一个表单（返回按钮表单）
         */
        form:last-of-type {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
        }

        /*
         * 选择器类型：后代标签选择器
         * 选择器：form:last-of-type button
         * 作用：设置返回按钮基础样式
         */
        form:last-of-type button {
            width: 100%;
            padding: 12px;
            border-radius: 14px;
            border: 1px solid #dbdbdb;
            background: #ffffff;
            color: #8e8e8e;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:last-of-type button:hover
         * 作用：返回按钮悬浮时加深边框、变色、轻微上浮
         */
        form:last-of-type button:hover {
            background: #fafafa;
            border-color: #a8a8a8;
            color: #262626;
            transform: translateY(-1px);
        }

        /*
         * 选择器类型：伪类选择器
         * 选择器：form:last-of-type button:active
         * 作用：返回按钮点击复位
         */
        form:last-of-type button:active {
            transform: translateY(0);
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 480px)
         * 作用：屏幕宽度≤480px 手机端适配，缩小边距、字号、内边距
         */
        @media (max-width: 480px) {
            form:first-of-type {
                padding: 32px 24px 28px;
                border-radius: 20px;
            }
            form:first-of-type::before {
                font-size: 22px;
            }
            form:first-of-type::after {
                font-size: 13px;
                margin-bottom: 24px;
            }
            .input-group input {
                padding: 18px 14px 6px;
                font-size: 14px;
            }
            form:first-of-type button[type="submit"] {
                padding: 13px;
                font-size: 15px;
            }
            p {
                padding: 12px 16px;
                font-size: 13px;
            }
            form:last-of-type button {
                padding: 12px;
                font-size: 14px;
            }
        }

        /*
         * 选择器类型：媒体查询
         * 选择器：@media (max-width: 360px)
         * 作用：小屏手机≤360px 进一步压缩尺寸
         */
        @media (max-width: 360px) {
            form:first-of-type {
                padding: 24px 16px 20px;
            }
            form:first-of-type::before {
                font-size: 20px;
            }
            .input-group input {
                padding: 16px 12px 4px;
                font-size: 13px;
            }
            form:first-of-type button[type="submit"] {
                font-size: 14px;
                padding: 12px;
            }
            p {
                font-size: 12px;
                padding: 10px 14px;
            }
            form:last-of-type button {
                font-size: 13px;
                padding: 10px;
            }
        }

        /*
         * 选择器类型：伪元素滚动条选择器
         * 选择器：::-webkit-scrollbar
         * 作用：自定义浏览器滚动条宽度
         */
        ::-webkit-scrollbar { width: 4px; }

        /*
         * 选择器类型：伪元素滚动条选择器
         * 选择器：::-webkit-scrollbar-thumb
         * 作用：自定义滚动条滑块颜色和圆角
         */
        ::-webkit-scrollbar-thumb { background: #dbdbdb; border-radius: 10px; }
    </style>
</head>
<body>

<div class="bg-deco">
    <span></span>
    <span></span>
    <span></span>
</div>

<form method="post">
    <div class="input-group">
        <input type="password" name="oldpwd" placeholder="旧密码" required>
        <label>旧密码</label>
    </div>
    <div class="input-group">
        <input type="password" name="newpwd" placeholder="新密码" required>
        <label>新密码</label>
    </div>
    <div class="input-group">
        <input type="password" name="repwd" placeholder="确认新密码" required>
        <label>确认新密码</label>
    </div>
    <button type="submit">确认修改</button>
</form>

<?php if($x): ?>
    <p><?php echo $x ?></p>
<?php endif ?>

<form method="post" action="welcom.php">
    <button type="submit">返回欢迎页面</button>
</form>

</body>
</html>