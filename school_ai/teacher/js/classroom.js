/* School AI classroom — adapted from room.htm / room6.js.
 * Three.js r128 + existing GLTFLoader. Original mouth canvas geometry is retained.
 * Full room geometry, original room6 texture repeats and original lighting.
 * One render loop; selected GLB and voice are configured per avatar.
 */
(() => {
    'use strict';

    const get = id => document.getElementById(id);
    const data = JSON.parse(get('classroom-data').textContent);
    const profiles = data.avatars || {};
    const lesson = data.lesson || { title: 'Virtual classroom', segments: [] };
    const segments = Array.isArray(lesson.segments) ? lesson.segments : [];
    const stage = get('stage');
    const status = get('stage-status');
    const notice = get('notice');
    const playButton = get('play');
    const avatarSelect = get('avatar-select');
    const speech = window.speechSynthesis;
    let scene, camera, renderer, clock, boardCanvas, boardTexture, boardContext;
    let avatar = null;
    let loadNumber = 0;
    let selected = data.selectedAvatar;
    let index = 0;
    let playing = false;
    let complete = false;
    let utterance = null;
    let generation = 0;
    let nextTimer = null;
    let mouthTimer = null;
    let mouthPulseTimer = null;
    let hadWordBoundary = false;
    let avatarMessage = '';

    const illustrationCache = new Map();

    function showNotice(message) {
        notice.textContent = message || avatarMessage;
    }

    function refreshControls() {
        const canBrowse = !!avatar && segments.length > 0;
        playButton.disabled = !canBrowse || !speech;
        get('previous').disabled = !canBrowse || index === 0;
        get('next').disabled = !canBrowse || index >= segments.length - 1;
        get('restart').disabled = !canBrowse;
        playButton.textContent = playing ? 'Pause lesson' : complete ? 'Replay lesson' : index === 0 ? 'Start lesson' : 'Resume lesson';
        get('progress').textContent = segments.length ? (index + 1) + ' / ' + segments.length : '0 / 0';
    }

    // Original room geometry and camera settings.

    function initScene() {
        if (!window.THREE || typeof THREE.GLTFLoader !== 'function') {
            throw new Error('Three.js or GLTFLoader.js could not be loaded. Check the shared universe/js path.');
        }

        scene = new THREE.Scene();

        camera = new THREE.PerspectiveCamera(75, 1, 0.1, 1000);
        camera.rotation.order = 'YXZ';

        const lessonCameraPosition = new THREE.Vector3(0, 2.7, 4);
        const lessonCameraTarget = new THREE.Vector3(0, 4.0, -6.3);

        function resetTeachingView() {
            camera.position.copy(lessonCameraPosition);
            camera.rotation.set(0, 0, 0);
        }

        resetTeachingView();

        renderer = new THREE.WebGLRenderer({
            antialias: true,
            powerPreference: 'high-performance'
        });

        renderer.setClearColor(0x202020);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

        stage.prepend(renderer.domElement);

        clock = new THREE.Clock();

        // Original lighting.

        const hemiLight = new THREE.HemisphereLight(
            0xffffff, 0x444444, 1.2
        );

        hemiLight.position.set(0, 20, 0);
        scene.add(hemiLight);

        scene.add(new THREE.AmbientLight(0xffffff, 0.8));

        const textureLoader = new THREE.TextureLoader();

        const roomWidth = 40;
        const roomDepth = 50;
        const wallHeight = 16;

        function surface(name, width, height, color, position, rotation, file, repeat, side) {

            const fallback = new THREE.MeshLambertMaterial({
                color,
                side
            });

            const mesh = new THREE.Mesh(
                new THREE.PlaneGeometry(width, height),
                fallback
            );

            mesh.name = name;
            mesh.position.set(...position);
            mesh.rotation.set(...rotation);

            scene.add(mesh);

            textureLoader.load(
                data.universeUrl + 'textures/' + file,
                texture => {
                    texture.wrapS = THREE.RepeatWrapping;
                    texture.wrapT = THREE.RepeatWrapping;
                    texture.repeat.set(...repeat);

                    mesh.material = new THREE.MeshLambertMaterial({
                        map: texture,
                        side
                    });

                    fallback.dispose();
                },
                undefined,
                () => console.warn('Using classroom fallback color for', file)
            );
        }

        // Room textures.

        surface(
            'room-floor',
            roomWidth, roomDepth, 0x888888,
            [0,0,0],
            [-Math.PI/2,0,0],
            'room1-floor.jpg',
            [25,25],
            THREE.FrontSide
        );

        surface(
            'room-back-wall',
            roomWidth, wallHeight, 0xaaaaaa,
            [0,wallHeight/2,-roomDepth/2],
            [0,0,0],
            'room1-walls.jpg',
            [8,2],
            THREE.DoubleSide
        );

        surface(
            'room-front-wall',
            roomWidth, wallHeight, 0xaaaaaa,
            [0,wallHeight/2,roomDepth/2],
            [0,Math.PI,0],
            'room1-walls.jpg',
            [8,2],
            THREE.DoubleSide
        );

        surface(
            'room-left-wall',
            roomDepth, wallHeight, 0xaaaaaa,
            [-roomWidth/2,wallHeight/2,0],
            [0,Math.PI/2,0],
            'room1-walls.jpg',
            [8,2],
            THREE.DoubleSide
        );

        surface(
            'room-right-wall',
            roomDepth, wallHeight, 0xaaaaaa,
            [roomWidth/2,wallHeight/2,0],
            [0,-Math.PI/2,0],
            'room1-walls.jpg',
            [8,2],
            THREE.DoubleSide
        );

        surface(
            'room-ceiling',
            roomWidth, roomDepth, 0x888888,
            [0,wallHeight,0],
            [Math.PI/2,0,0],
            'room1-ceiling.jpg',
            [4,5],
            THREE.FrontSide
        );

        // Presentation screen frame.

        const frame = new THREE.Mesh(
            new THREE.BoxGeometry(8.95, 5.08, 0.18),
            new THREE.MeshBasicMaterial({
                color: 0x203b43
            })
        );

        frame.position.set(2.05, 3.15, -6.8);
        scene.add(frame);

        const standMaterial = new THREE.MeshLambertMaterial({
            color: 0x26363b
        });

        for (const x of [-0.9, 5.0]) {

            const leg = new THREE.Mesh(
                new THREE.BoxGeometry(.18, .66, .28),
                standMaterial
            );

            leg.position.set(x, .33, -6.8);
            scene.add(leg);

            const foot = new THREE.Mesh(
                new THREE.BoxGeometry(.55, .08, .85),
                standMaterial
            );

            foot.position.set(x, .04, -6.8);
            scene.add(foot);
        }

        // Presentation screen canvas.

        boardCanvas = document.createElement('canvas');
        boardCanvas.width = 1600;
        boardCanvas.height = 900;

        boardContext = boardCanvas.getContext('2d');
        boardTexture = new THREE.CanvasTexture(boardCanvas);

        const display = new THREE.Mesh(
            new THREE.PlaneGeometry(8.64, 4.86),
            new THREE.MeshBasicMaterial({
                map: boardTexture,
                toneMapped: false
            })
        );

        display.position.set(2.05, 3.15, -6.69);
        scene.add(display);

        // Room navigation.

        let exploring = false;
        const pressed = new Set();
        let drag = null;

        const canvas = renderer.domElement;
        const nav = document.createElement('button');

        nav.type = 'button';
        nav.textContent = 'Explore room';
        nav.title = 'Enable room movement (WASD / arrows, Q/E, drag to look)';
        nav.setAttribute('aria-pressed', 'false');

        get('fullscreen').insertAdjacentElement('afterend', nav);

        function resize() {
            const w = stage.clientWidth;
            const h = stage.clientHeight;

            if (!w || !h) return;

            camera.aspect = w / h;

            const halfHeight = Math.max(5.4, 7.6 / camera.aspect);

            camera.fov = exploring
                ? 75
                : THREE.MathUtils.radToDeg(
                    2 * Math.atan(halfHeight / 14.3)
                );

            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }

        nav.addEventListener('click', () => {

            exploring = !exploring;

            nav.textContent = exploring
                ? 'Return to lesson view'
                : 'Explore room';

            nav.setAttribute('aria-pressed', String(exploring));

            pressed.clear();
            drag = null;

            if (exploring) {
                canvas.style.cursor = 'grab';
                canvas.style.touchAction = 'none';

                showNotice(
                    'WASD / arrows: move · Q/E: down/up · Drag: look around. Click Return to lesson view to reset.'
                );

            } else {
                canvas.style.cursor = '';
                canvas.style.touchAction = '';

                resetTeachingView();
                showNotice(avatarMessage);
            }

            resize();
        });

        const moveKeys = new Set([
            'w','a','s','d',
            'arrowup','arrowdown',
            'arrowleft','arrowright',
            'q','e'
        ]);

        window.addEventListener('keydown', event => {

            const key = event.key.toLowerCase();

            if (
                !exploring ||
                !moveKeys.has(key) ||
                /^(INPUT|TEXTAREA|SELECT)$/.test(event.target?.tagName || '') ||
                event.target?.isContentEditable
            ) return;

            event.preventDefault();
            pressed.add(key);
        });

        window.addEventListener('keyup', event => {
            pressed.delete(event.key.toLowerCase());
        });

        window.addEventListener('blur', () => {
            pressed.clear();
            drag = null;
        });

        canvas.addEventListener('pointerdown', event => {

            if (!exploring ||
                (event.pointerType === 'mouse' && event.button !== 0)
            ) return;

            drag = {
                id: event.pointerId,
                x: event.clientX,
                y: event.clientY
            };

            canvas.setPointerCapture(event.pointerId);
            canvas.style.cursor = 'grabbing';
        });

        canvas.addEventListener('pointermove', event => {

            if (!exploring || !drag ||
                drag.id !== event.pointerId
            ) return;

            camera.rotation.y -=
                (event.clientX - drag.x) * .003;

            camera.rotation.x = THREE.MathUtils.clamp(
                camera.rotation.x -
                (event.clientY - drag.y) * .003,
                -1.3,
                1.3
            );

            drag.x = event.clientX;
            drag.y = event.clientY;
        });

        function endDrag(event) {

            if (!drag || drag.id !== event.pointerId) return;

            drag = null;
            canvas.style.cursor = exploring ? 'grab' : '';
        }

        canvas.addEventListener('pointerup', endDrag);
        canvas.addEventListener('pointercancel', endDrag);
        canvas.addEventListener('lostpointercapture', endDrag);

        function moveCamera(delta) {

            if (!exploring) return;

            const forward =
                Number(pressed.has('w') || pressed.has('arrowup')) -
                Number(pressed.has('s') || pressed.has('arrowdown'));

            const right =
                Number(pressed.has('d') || pressed.has('arrowright')) -
                Number(pressed.has('a') || pressed.has('arrowleft'));

            const vertical =
                Number(pressed.has('e')) -
                Number(pressed.has('q'));

            const step = 5 * delta;
            const yaw = camera.rotation.y;

            camera.position.x += (
                right * Math.cos(yaw) -
                forward * Math.sin(yaw)
            ) * step;

            camera.position.z += (
                -right * Math.sin(yaw) -
                forward * Math.cos(yaw)
            ) * step;

            camera.position.y += vertical * step;

            camera.position.x = THREE.MathUtils.clamp(
                camera.position.x, -19, 19
            );

            camera.position.z = THREE.MathUtils.clamp(
                camera.position.z, -24, 24
            );

            camera.position.y = THREE.MathUtils.clamp(
                camera.position.y, 2, 10
            );
        }

        window.addEventListener('resize', resize);

        if ('ResizeObserver' in window) {
            new ResizeObserver(resize).observe(stage);
        }

        resize();

        function animate() {

            requestAnimationFrame(animate);

            const delta = Math.min(clock.getDelta(), 0.1);

            moveCamera(delta);

            if (avatar && avatar.mixer) {
                avatar.mixer.update(delta);
            }

            renderer.render(scene, camera);
        }

        animate();
    }

    // Text wrapping.

    function wrap(ctx, str, maxWidth) {

        const output = [];

        for (const paragraph of String(str).split(/\r\n|\r|\n/)) {

            const words = paragraph.trim().split(/\s+/).filter(Boolean);

            let line = '';

            for (const word of words) {

                const candidate = line ? line + ' ' + word : word;

                if (line && ctx.measureText(candidate).width > maxWidth) {
                    output.push(line);
                    line = word;
                } else {
                    line = candidate;
                }
            }

            output.push(line);
        }

        return output;
    }

    // Presentation image loading.

    function illustrationFor(item) {

        const url = item && item.image;

        if (typeof url !== 'string' || !url) return null;

        if (illustrationCache.has(url)) {
            return illustrationCache.get(url);
        }

        const image = new Image();

        const entry = {
            image,
            state: 'loading',
            ready: null
        };

        illustrationCache.set(url, entry);

        entry.ready = new Promise(resolve => {

            const finish = state => {

                entry.state = state;

                if (
                    segments[index] &&
                    segments[index].image === url &&
                    boardContext
                ) {
                    drawBoard();
                }

                resolve();
            };

            image.onload = () => finish(
                image.naturalWidth && image.naturalHeight
                    ? 'ready'
                    : 'error'
            );

            image.onerror = () => {
                console.warn(
                    'Classroom illustration could not be loaded:',
                    url
                );
                finish('error');
            };

            image.crossOrigin = 'anonymous';
            image.src = url;
        });

        return entry;
    }

    function preloadIllustrations() {

        for (const item of segments) {
            illustrationFor(item);
        }
    }

    function screenText(item) {

        if (!item) return 'Choose an available lesson.';

        if (
            typeof item.display === 'string' &&
            item.display.trim()
        ) {
            return item.display;
        }

        const words = String(
            item.text || ''
        ).trim().split(/\s+/);

        return words.length > 18
            ? words.slice(0, 18).join(' ') + '…'
            : words.join(' ');
    }

    // Presentation color scheme.

    const boardPalette = {

        background: '#fffaf0',
        navy: '#263b70',
        heading: '#293966',
        ink: '#20324e',
        yellow: '#ffc74a',

        rows: [
            {
                fill: '#e2f3fc',
                accent: '#0787bb'
            },
            {
                fill: '#e4f6e9',
                accent: '#2c9c65'
            },
            {
                fill: '#fff0ce',
                accent: '#cf8524'
            },
            {
                fill: '#f0e9ff',
                accent: '#7954bf'
            }
        ]
    };

    function roundedRect(ctx, x, y, w, h, radius) {

        const r = Math.min(radius, w / 2, h / 2);

        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.lineTo(x + w - r, y);
        ctx.quadraticCurveTo(x + w, y, x + w, y + r);
        ctx.lineTo(x + w, y + h - r);
        ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        ctx.lineTo(x + r, y + h);
        ctx.quadraticCurveTo(x, y + h, x, y + h - r);
        ctx.lineTo(x, y + r);
        ctx.quadraticCurveTo(x, y, x + r, y);
        ctx.closePath();
        ctx.fill();
    }

    // Draw illustrated slides.

    function drawIllustratedBoard(ctx, entry, text) {

        const w = boardCanvas.width;
        const h = boardCanvas.height;

        let fontSize = 44;
        let lines;

        do {

            ctx.font = 'bold ' + fontSize + 'px Arial, sans-serif';

            lines = wrap(ctx, text, w - 120);

            if (
                lines.length * fontSize * 1.17 <= 142 ||
                fontSize <= 28
            ) break;

            fontSize -= 4;

        } while (true);

        if (lines.length * fontSize * 1.17 > 142) {

            const maxLines = Math.max(
                1,
                Math.floor(142 / (fontSize * 1.17))
            );

            lines = lines.slice(0, maxLines);
            lines[maxLines - 1] += '…';
        }

        const lineHeight = fontSize * 1.17;

        const captionHeight = Math.ceil(
            lines.length * lineHeight + 35
        );

        const imageHeight = h - captionHeight;
        const image = entry.image;

        const scale = Math.min(
            w / image.naturalWidth,
            imageHeight / image.naturalHeight
        );

        const drawWidth = image.naturalWidth * scale;
        const drawHeight = image.naturalHeight * scale;

        ctx.fillStyle = boardPalette.background;
        ctx.fillRect(0, 0, w, h);

        ctx.drawImage(
            image,
            (w - drawWidth) / 2,
            (imageHeight - drawHeight) / 2,
            drawWidth,
            drawHeight
        );

        ctx.fillStyle = boardPalette.navy;
        ctx.fillRect(0, imageHeight, w, captionHeight);

        ctx.fillStyle = boardPalette.yellow;
        ctx.fillRect(0, imageHeight, w, 7);

        ctx.fillStyle = '#ffffff';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        for (let i = 0; i < lines.length; i++) {

            ctx.fillText(
                lines[i],
                w / 2,
                imageHeight + 19 + (i + .5) * lineHeight,
                w - 120
            );
        }

        ctx.textAlign = 'start';
        ctx.textBaseline = 'alphabetic';

        boardTexture.needsUpdate = true;
    }

    // Draw text-only slides.

    function drawTextBoard(ctx, heading, text) {

        const w = boardCanvas.width;
        const h = boardCanvas.height;
        const palette = boardPalette;

        ctx.textAlign = 'start';
        ctx.textBaseline = 'alphabetic';

        ctx.fillStyle = palette.background;
        ctx.fillRect(0, 0, w, h);

        // Lesson title bar.

        ctx.fillStyle = palette.navy;
        ctx.fillRect(0, 0, w, 130);

        ctx.fillStyle = palette.yellow;
        ctx.fillRect(0, 112, w, 8);

        // LESSON TITLE FONT SIZE

ctx.fillStyle = '#fff';
ctx.font = 'bold 72px Arial, sans-serif';
ctx.textAlign = 'center';

ctx.fillText(
    lesson.title,
    w / 2,
    78,
    w - 420
);
        // Slide number.

        ctx.textAlign = 'right';
        ctx.font = 'bold 35px Arial, sans-serif';

        ctx.fillText(
            segments.length
                ? (index + 1) + ' / ' + segments.length
                : '0 / 0',
            w - 62,
            70
        );

        ctx.textAlign = 'start';

        // SLIDE HEADING FONT SIZE

        ctx.fillStyle = palette.heading;

        let headingSize = 62;
        let headingLines;

        do {

            ctx.font = 'bold ' + headingSize + 'px Arial, sans-serif';

            headingLines = wrap(
                ctx,
                heading || lesson.title,
                w - 128
            );

            if (headingLines.length <= 2 || headingSize <= 40) {
                break;
            }

            headingSize -= 4;

        } while (true);

        let y = 168 + headingSize;

        for (const line of headingLines.slice(0, 2)) {

            ctx.fillText(line, 64, y, w - 128);

            y += headingSize * 1.1;
        }

        const top = y - headingSize * .66 + 19;
        const bottom = h - 46;
        const bodyHeight = Math.max(180, bottom - top);

        // Separate learning points into colorful panels.

        let rows = String(text)
            .split(/\r\n|\r|\n/)
            .map(s => s.trim())
            .filter(Boolean);

        if (!rows.length) {
            rows = [''];
        }

        if (rows.length > 5) {
            rows = [rows.join('  ')];
        }

        const gap = 12;
        const cardX = 64;
        const cardW = w - cardX * 2;
        const textW = cardW - 87;

        // LEARNING POINTS FONT SIZE

        let fontSize = rows.length <= 2 ? 60 : 54;

        let groups;
        let lineHeight;
        let rowHeights;
        let total;

        do {

            ctx.font = 'bold ' + fontSize + 'px Arial, sans-serif';

            lineHeight = fontSize * 1.16;

            groups = rows.map(
                row => wrap(ctx, row, textW)
            );

            rowHeights = groups.map(
                lines => Math.max(
                    76,
                    lines.length * lineHeight + 32
                )
            );

            total = rowHeights.reduce(
                (sum, height) => sum + height,
                0
            ) + gap * (groups.length - 1);

            if (
                total <= bodyHeight ||
                fontSize <= 25
            ) break;

            fontSize -= 3;

        } while (true);

        // Bound unusually long text.

        if (total > bodyHeight) {

            const approx = Math.max(
                1,
                Math.floor(
                    (
                        bodyHeight -
                        gap * (groups.length - 1) -
                        32 * groups.length
                    ) / lineHeight
                )
            );

            let left = approx;

            groups = groups.map((lines, i) => {

                const take = Math.max(
                    1,
                    left - (groups.length - i - 1)
                );

                const visible = lines.slice(0, take);

                if (visible.length < lines.length) {
                    visible[visible.length - 1] += '…';
                }

                left -= visible.length;

                return visible;
            });

            rowHeights = groups.map(
                lines => Math.max(
                    50,
                    lines.length * lineHeight + 24
                )
            );

            total = rowHeights.reduce(
                (sum, height) => sum + height,
                0
            ) + gap * (groups.length - 1);
        }

        const extra = Math.min(
            85,
            Math.max(
                0,
                (bodyHeight - total) / groups.length
            )
        );

        rowHeights = rowHeights.map(
            height => height + extra
        );

        total += extra * groups.length;

        let cardY = top + Math.max(
            0,
            (bodyHeight - total) / 2
        );

        ctx.textBaseline = 'middle';
        ctx.font = 'bold ' + fontSize + 'px Arial, sans-serif';

        for (let i = 0; i < groups.length; i++) {

            const theme =
                palette.rows[i % palette.rows.length];

            const cardH = rowHeights[i];

            ctx.fillStyle = theme.fill;

            roundedRect(
                ctx,
                cardX,
                cardY,
                cardW,
                cardH,
                20
            );

            ctx.fillStyle = theme.accent;

            roundedRect(
                ctx,
                cardX + 15,
                cardY + 16,
                12,
                cardH - 32,
                6
            );

            ctx.fillStyle = palette.ink;

            const lines = groups[i];

            const textY = cardY + (
                cardH - lines.length * lineHeight
            ) / 2;

            for (let j = 0; j < lines.length; j++) {

                ctx.fillText(
                    lines[j],
                    cardX + 52,
                    textY + (j + .5) * lineHeight,
                    textW
                );
            }

            cardY += cardH + gap;
        }

        ctx.textBaseline = 'alphabetic';

        boardTexture.needsUpdate = true;
    }

    function drawBoard() {

        if (!boardContext) return;

        const ctx = boardContext;
        const item = segments[index];
        const text = screenText(item);

        const illustration = illustrationFor(item);

        if (
            illustration &&
            illustration.state === 'ready'
        ) {

            drawIllustratedBoard(
                ctx,
                illustration,
                text
            );

        } else {

            drawTextBoard(
                ctx,
                item && item.heading
                    ? item.heading
                    : lesson.title,
                text
            );
        }
    }

    function displaySegment() {

        drawBoard();
        refreshControls();
    }

    function waitForIllustration(entry, milliseconds) {

        return new Promise(resolve => {

            const timer = setTimeout(
                resolve,
                milliseconds
            );

            entry.ready.then(() => {
                clearTimeout(timer);
                resolve();
            });
        });
    }

    // Procedural mouth overlay.

    function attachMouth(model, config) {

        if (!config || !config.enabled) return null;

        const bones = [];

        model.traverse(node => {
            if (node.isBone) bones.push(node);
        });

        console.log(
            'Avatar bones:',
            bones.map(b => b.name)
        );

        const names = [
            config.bone,
            'headx',
            'head'
        ].filter(Boolean).map(
            x => String(x).toLowerCase()
        );

        let head = null;

        for (const name of names) {

            head = bones.find(
                b => b.name.toLowerCase() === name
            ) || bones.find(
                b => b.name.toLowerCase().includes(name)
            );

            if (head) break;
        }

        if (!head) return null;

        const canvas = document.createElement('canvas');

        canvas.width = 128;
        canvas.height = 64;

        const ctx = canvas.getContext('2d');

        const texture = new THREE.CanvasTexture(canvas);

        const material = new THREE.MeshBasicMaterial({

            map: texture,
            transparent: true,
            opacity: .98,
            side: THREE.DoubleSide,
            toneMapped: false,
            depthWrite: false
        });

        const mouth = new THREE.Mesh(
            new THREE.CircleGeometry(
                config.radius || .35,
                32
            ),
            material
        );

        mouth.name = 'school-ai-mouth';

        mouth.scale.set(
            ...(config.scale || [.4,.2,.2])
        );

        mouth.position.set(
            ...(config.position || [0,.2,.435])
        );

        mouth.rotation.set(
            ...(config.rotation || [0,0,0])
        );

        mouth.renderOrder = 2;

        head.add(mouth);

        function draw(shape) {

            ctx.clearRect(0,0,128,64);

            ctx.shadowColor = 'rgba(0,0,0,.3)';
            ctx.shadowBlur = 5;
            ctx.strokeStyle = '#000';
            ctx.fillStyle = '#000';
            ctx.lineCap = 'round';

            ctx.beginPath();

            if (shape === 'open') {

                ctx.ellipse(
                    64,32,35,18,0,0,2*Math.PI
                );

                ctx.fill();

            } else if (shape === 'wide') {

                ctx.ellipse(
                    64,32,48,26,0,0,2*Math.PI
                );

                ctx.fill();

            } else {

                ctx.moveTo(30,32);
                ctx.lineTo(98,32);
                ctx.lineWidth = 8;
                ctx.stroke();
            }

            texture.needsUpdate = true;
        }

        draw('closed');

        return { draw };
    }

    function disposeModel(root) {

        if (!root) return;

        const materials = new Set();
        const geometries = new Set();
        const textures = new Set();

        root.traverse(n => {

            if (n.geometry) {
                geometries.add(n.geometry);
            }

            for (const mat of (
                Array.isArray(n.material)
                    ? n.material
                    : n.material
                        ? [n.material]
                        : []
            )) {

                materials.add(mat);

                Object.values(mat).forEach(v => {
                    if (v && v.isTexture) {
                        textures.add(v);
                    }
                });
            }
        });

        textures.forEach(t => t.dispose());
        materials.forEach(m => m.dispose());
        geometries.forEach(g => g.dispose());
    }

    function removeAvatar() {

        if (!avatar) return;

        if (avatar.mixer) {

            avatar.mixer.stopAllAction();
            avatar.mixer.uncacheRoot(avatar.model);
        }

        scene.remove(avatar.group);

        disposeModel(avatar.group);

        avatar = null;
    }

    // Load selected avatar.

    async function selectAvatar(id) {

        stopSpeech();

        const ticket = ++loadNumber;
        const profile = profiles[id];

        selected = id;

        removeAvatar();
        refreshControls();

        if (!profile) {
            status.textContent = 'Unknown avatar.';
            return;
        }

        const url = new URL(window.location.href);

        url.searchParams.set('avatar', id);

        history.replaceState(null, '', url);

        avatarMessage = '';

        showNotice('');

        status.textContent = 'Loading ' + profile.label + '…';

        if (profile.available === false) {

            status.textContent =
                'Model file missing: ' + profile.model;

            return;
        }

        try {

            const gltf = await new Promise(
                (resolve, reject) => new THREE.GLTFLoader().load(
                    profile.url,
                    resolve,
                    undefined,
                    reject
                )
            );

            if (ticket !== loadNumber) {

                disposeModel(gltf.scene);
                return;
            }

            const model = gltf.scene;

            model.position.set(0,0,0);
            model.rotation.set(0,0,0);

            const scale = Number(profile.scale) || 1;

            model.scale.setScalar(scale);

            const group = new THREE.Group();

            group.add(model);

            group.rotation.y = THREE.MathUtils.degToRad(
                Number(profile.rotationY) || 0
            );

            const box = new THREE.Box3().setFromObject(group);

            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            const height = Number(profile.targetHeight) || 4.65;

            const fit = size.y > 0 && profile.autoFit !== false
                ? height / size.y
                : 1;

            group.scale.setScalar(fit);

            const o = Array.isArray(profile.offset)
                ? profile.offset
                : [0,0,0];

            // AVATAR POSITION

            group.position.set(
                -5.0 - center.x * fit + (Number(o[0]) || 0),
                -box.min.y * fit + (Number(o[1]) || 0),
                -5.8 - center.z * fit + (Number(o[2]) || 0)
            );

            const clips = gltf.animations || [];

            const clip = clips.find(
                c => c.name === profile.idleAnimation
            ) || clips.find(
                c => /idle/i.test(c.name)
            ) || clips[0];

            let mixer = null;

            if (clip) {

                mixer = new THREE.AnimationMixer(model);

                const action = mixer.clipAction(clip);

                action.setLoop(
                    THREE.LoopRepeat,
                    Infinity
                );

                action.play();
            }

            const mouth = attachMouth(
                model,
                profile.mouth
            );

            scene.add(group);

            avatar = {
                group,
                model,
                mixer,
                mouth,
                profile
            };

            status.textContent = '';

            avatarMessage = mouth
                ? ''
                : 'Mouth overlay disabled or head bone not found. Configure this avatar in config/avatars.json.';

            if (!speech) {
                avatarMessage +=
                    ' Speech synthesis is unavailable in this browser.';
            }

            showNotice(avatarMessage);
            displaySegment();

        } catch (error) {

            if (ticket !== loadNumber) return;

            console.error(
                'Avatar load failed:',
                error
            );

            status.textContent =
                'Could not load ' +
                profile.model +
                '. Check the GLB file and GLTFLoader.';

            refreshControls();
        }
    }

    function drawMouth(shape) {

        if (avatar && avatar.mouth) {
            avatar.mouth.draw(shape);
        }
    }

    function clearSpeechTimers() {

        clearTimeout(nextTimer);
        clearTimeout(mouthTimer);
        clearInterval(mouthPulseTimer);

        nextTimer = null;
        mouthTimer = null;
        mouthPulseTimer = null;
    }

    function stopSpeech() {

        ++generation;

        playing = false;

        clearSpeechTimers();

        if (utterance) {

            utterance.onstart = null;
            utterance.onboundary = null;
            utterance.onend = null;
            utterance.onerror = null;

            if (speech) {
                speech.cancel();
            }

            utterance = null;
        }

        drawMouth('closed');

        refreshControls();
    }

    function showSpeechError(event, token) {

        if (token !== generation) return;

        stopSpeech();

        showNotice(
            'Speech stopped (' +
            (event.error || 'unknown error') +
            '). Press Start/Resume to retry this segment.'
        );
    }

    // Deliver current lesson segment.

    async function speakSegment() {

        if (
            !playing ||
            !avatar ||
            !speech ||
            !segments[index]
        ) return;

        const token = ++generation;

        clearSpeechTimers();

        displaySegment();

        showNotice(avatarMessage);

        const illustration = illustrationFor(
            segments[index]
        );

        if (
            illustration &&
            illustration.state === 'loading'
        ) {

            await waitForIllustration(
                illustration,
                1500
            );

            if (
                token !== generation ||
                !playing ||
                !avatar
            ) return;
        }

        const profile = avatar.profile;

        const u = new SpeechSynthesisUtterance(
            segments[index].text
        );

        utterance = u;

        u.lang = profile.language || 'en-US';
        u.pitch = Number(profile.pitch ?? 1);
        u.rate = Number(profile.rate ?? .95);

        const voices = speech.getVoices();

        const voice = voices.find(
            v => v.name === profile.voice
        ) || voices.find(
            v => profile.voice && v.name.includes(profile.voice)
        ) || voices.find(
            v => v.lang === u.lang
        ) || voices.find(
            v => v.lang.split('-')[0] === u.lang.split('-')[0]
        );

        if (voice) {
            u.voice = voice;
        }

        let pulse = 0;

        hadWordBoundary = false;

        u.onstart = () => {

            if (token !== generation || !playing) return;

            drawMouth('open');

            mouthPulseTimer = setInterval(() => {

                if (
                    token !== generation ||
                    !playing ||
                    hadWordBoundary
                ) return;

                const states = [
                    'open',
                    'closed',
                    'wide',
                    'closed'
                ];

                drawMouth(
                    states[pulse++ % states.length]
                );

            }, 135);
        };

        u.onboundary = event => {

            if (
                token !== generation ||
                !playing ||
                event.name !== 'word'
            ) return;

            hadWordBoundary = true;

            clearInterval(mouthPulseTimer);
            clearTimeout(mouthTimer);

            drawMouth('open');

            mouthTimer = setTimeout(() => {

                if (
                    token === generation &&
                    playing
                ) {
                    drawMouth('closed');
                }

            }, 150);
        };

        u.onend = () => {

            if (token !== generation || !playing) return;

            utterance = null;

            clearSpeechTimers();

            drawMouth('closed');

            if (index + 1 >= segments.length) {

                playing = false;
                complete = true;

                showNotice('Lesson completed.');

                refreshControls();

                return;
            }

            nextTimer = setTimeout(() => {

                if (
                    token !== generation ||
                    !playing
                ) return;

                index++;

                speakSegment();

            }, 450);
        };

        u.onerror = event => {
            showSpeechError(event, token);
        };

        try {

            speech.speak(u);

        } catch (error) {

            showSpeechError(
                {error: error.message},
                token
            );
        }
    }

    // Lesson navigation.

    function seek(to) {

        const resume = playing;

        stopSpeech();

        complete = false;

        index = Math.max(
            0,
            Math.min(
                segments.length - 1,
                to
            )
        );

        displaySegment();

        if (resume) {

            playing = true;

            refreshControls();

            speakSegment();
        }
    }

    playButton.addEventListener('click', () => {

        if (playing) {

            stopSpeech();

            showNotice(
                'Paused. Resume repeats the current segment.'
            );

            return;
        }

        if (
            !avatar ||
            !segments.length ||
            !speech
        ) return;

        if (complete) {

            index = 0;
            complete = false;
        }

        playing = true;

        refreshControls();

        speakSegment();
    });

    get('previous').addEventListener(
        'click',
        () => seek(index - 1)
    );

    get('next').addEventListener(
        'click',
        () => seek(index + 1)
    );

    get('restart').addEventListener(
        'click',
        () => seek(0)
    );

    avatarSelect.addEventListener(
        'change',
        () => selectAvatar(avatarSelect.value)
    );

    get('fullscreen').addEventListener(
        'click',
        async () => {

            try {

                if (document.fullscreenElement) {

                    await document.exitFullscreen();

                } else if (
                    document.documentElement.requestFullscreen
                ) {

                    await document.documentElement.requestFullscreen();

                } else {

                    showNotice(
                        'Fullscreen is not supported by this browser.'
                    );
                }

            } catch (_) {

                showNotice(
                    'Fullscreen is not available.'
                );
            }
        }
    );

    window.addEventListener(
        'pagehide',
        stopSpeech
    );

    get('lesson-form').addEventListener(
        'submit',
        stopSpeech
    );

    // Initialize classroom.

    try {

        initScene();

        preloadIllustrations();

        if (speech) {
            speech.getVoices();
        }

        displaySegment();

        selectAvatar(selected);

    } catch (error) {

        status.textContent = error.message;

        console.error(error);
    }

})();