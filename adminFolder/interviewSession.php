<?php
$roomId = $_GET['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Interview</title>
    <style>
        video {
            width: 45%;
            margin: 5px;
        }
    </style>
</head>
<body>
    <h2>Video Interview</h2>
    <video id="localVideo" autoplay muted></video>
    <video id="remoteVideo" autoplay></video>

    <script src="https://cdn.socket.io/4.0.0/socket.io.min.js"></script>
    <script>
        const roomId = '<?php echo $roomId; ?>';
        const socket = io('http://10.160.22.189:3000');
        const localVideo = document.getElementById('localVideo');
        const remoteVideo = document.getElementById('remoteVideo');

        let localStream;
        let peerConnection;
        const configuration = {
            iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
        };

        // Get media stream
        navigator.mediaDevices.getUserMedia({ video: true, audio: true })
            .then(stream => {
                localVideo.srcObject = stream;
                localStream = stream;

                socket.emit('join', roomId);
            });

        // Handle signaling messages
        socket.on('signal', data => {
            if (data.type === 'offer') {
                handleOffer(data);
            } else if (data.type === 'answer') {
                handleAnswer(data);
            } else if (data.type === 'candidate') {
                handleCandidate(data);
            }
        });

        socket.on('user-joined', userId => {
            createPeerConnection();
            localStream.getTracks().forEach(track => {
                peerConnection.addTrack(track, localStream);
            });
            peerConnection.createOffer()
                .then(offer => {
                    peerConnection.setLocalDescription(offer);
                    socket.emit('signal', { type: 'offer', sdp: offer.sdp, roomId });
                });
        });

        function createPeerConnection() {
            peerConnection = new RTCPeerConnection(configuration);
            peerConnection.onicecandidate = event => {
                if (event.candidate) {
                    socket.emit('signal', { type: 'candidate', candidate: event.candidate, roomId });
                }
            };
            peerConnection.ontrack = event => {
                remoteVideo.srcObject = event.streams[0];
            };
        }

        function handleOffer(data) {
            createPeerConnection();
            peerConnection.setRemoteDescription(new RTCSessionDescription({ type: 'offer', sdp: data.sdp }));
            localStream.getTracks().forEach(track => {
                peerConnection.addTrack(track, localStream);
            });
            peerConnection.createAnswer()
                .then(answer => {
                    peerConnection.setLocalDescription(answer);
                    socket.emit('signal', { type: 'answer', sdp: answer.sdp, roomId });
                });
        }

        function handleAnswer(data) {
            peerConnection.setRemoteDescription(new RTCSessionDescription({ type: 'answer', sdp: data.sdp }));
        }

        function handleCandidate(data) {
            peerConnection.addIceCandidate(new RTCIceCandidate(data.candidate));
        }
    </script>
</body>
</html>
