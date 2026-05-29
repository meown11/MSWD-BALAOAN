<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PWD Booklet Filler</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; padding: 20px; }
        .main-wrapper { display: flex; flex-wrap: wrap; gap: 40px; justify-content: center; align-items: flex-start; }
        .form-container { width: 450px; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .field-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #34495e; }
        input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }

        .booklet-wrapper { width: 850px; flex-shrink: 0; position: relative; }
        .booklet-container { display: grid; width: 100%; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); } 
        .booklet-container > * { grid-area: 1 / 1; }
        .booklet-container img { width: 100%; height: auto; display: block; }

        .text-layer { position: relative; width: 100%; height: 100%; }
        .data-text { position: absolute; font-size: 16px; font-weight: bold; color: #000; white-space: nowrap; }

        #captured-photo { position: absolute; top: 116px; left: 592px; width: 140px; height: 105px; object-fit: cover; }
        
        /* Camera control styles */
        #camera-ui { display: none; margin-top: 10px; }
        #video { background: #000; display: block; margin-bottom: 5px; }

        .p-control { top: 220px; left: 677px; }
        .p-name { top: 316px; left: 520px; }
        .p-dob { top: 340px; left: 570px; }
        .p-sex { top: 340px; left: 750px; }
        .p-address { top: 366px; left: 531px; }
        .p-pwd { top: 390px; left: 558px; }

        @media print {
            body * { visibility: hidden; }
            .booklet-wrapper, .booklet-wrapper * { visibility: visible; }
            .booklet-wrapper { position: absolute; left: 0; top: 20px; width: 850px !important; }
            @page { size: A4 portrait; margin: 0; }
            body { margin: 0 !important; padding: 0 !important; }
            .booklet-container { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <div class="form-container no-print">
        <h2>Fill PWD Details</h2>
        <div class="field-group">
            <label>ID Photo</label>
            <button id="btn-init-camera" onclick="initCamera()">Use Camera for ID</button>
            
            <div id="camera-ui">
                <video id="video" width="200" height="200" autoplay></video>
                <button onclick="capturePhoto()">Capture</button>
            </div>
        </div>
        <div class="field-group"><label>Control Number</label><input type="text" oninput="update('control', this.value)"></div>
        <div class="field-group"><label>Name</label><input type="text" oninput="update('name', this.value)"></div>
        <div class="field-group"><label>Date of Birth</label><input type="text" oninput="update('dob', this.value)"></div>
        <div class="field-group"><label>Sex</label><input type="text" oninput="update('sex', this.value)"></div>
        <div class="field-group"><label>Address</label><input type="text" oninput="update('address', this.value)"></div>
        <div class="field-group"><label>PWD ID No.</label><input type="text" oninput="update('pwd', this.value)"></div>
        <button onclick="window.print()" style="width:100%; padding:15px; background:#27ae60; color:white; border:none; border-radius:5px; cursor:pointer;">Print Booklet</button>
    </div>

    <div class="booklet-wrapper">
        <div class="booklet-container">
            <img src="medicine_pwd.png" alt="Booklet">
            <img id="captured-photo" src="" alt="">
            <div class="text-layer">
                <div id="out-control" class="data-text p-control"></div>
                <div id="out-name" class="data-text p-name"></div>
                <div id="out-dob" class="data-text p-dob"></div>
                <div id="out-sex" class="data-text p-sex"></div>
                <div id="out-address" class="data-text p-address"></div>
                <div id="out-pwd" class="data-text p-pwd"></div>
            </div>
        </div>
    </div>
</div>

<canvas id="canvas" style="display:none;"></canvas>

<script>
    const video = document.getElementById('video');
    const cameraUI = document.getElementById('camera-ui');
    const initBtn = document.getElementById('btn-init-camera');
    const canvas = document.getElementById('canvas');
    const photo = document.getElementById('captured-photo');

    function initCamera() {
        navigator.mediaDevices.getUserMedia({ video: true }).then(stream => {
            video.srcObject = stream;
            cameraUI.style.display = 'block';
            initBtn.style.display = 'none';
        }).catch(err => {
            alert("Camera access denied or not available.");
        });
    }

    function capturePhoto() {
        canvas.getContext('2d').drawImage(video, 0, 0, 200, 200);
        photo.src = canvas.toDataURL('image/png');
    }

    function update(id, val) {
        document.getElementById('out-' + id).innerText = val;
    }
</script>

</body>
</html>