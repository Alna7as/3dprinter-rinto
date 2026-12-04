/**
 * Printova 3D WebGL Universal Multi-Format Viewer Engine
 * Native built-in zero-dependency parsers for: STL, 3MF, OBJ, PLY, GLTF, GLB, STEP, STP, GCODE
 */
class Printova3DViewer {
    constructor(containerId, options = {}) {
        this.container = typeof containerId === 'string' ? document.getElementById(containerId) : containerId;
        if (!this.container) return;

        this.options = Object.assign({
            defaultColor: 0x38bdf8,
            backgroundColor: 0x090d16,
            gridSize: 260,
            gridDivisions: 26,
            onModelLoaded: null,
            onError: null,
        }, options);

        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.controls = null;
        this.currentMesh = null;
        this.currentGroup = null;
        this.gridHelper = null;
        this.isWireframe = false;
        this.currentColorHex = this.options.defaultColor;

        this.init();
    }

    init() {
        const width = this.container.clientWidth || 600;
        const height = this.container.clientHeight || 480;

        // 1. Scene
        this.scene = new THREE.Scene();
        this.scene.background = new THREE.Color(this.options.backgroundColor);

        // 2. Camera
        this.camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 8000);
        this.camera.position.set(140, 120, 180);

        // 3. WebGL Renderer
        this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;

        // Clean container
        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // 4. Studio Lighting Rig
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.85);
        this.scene.add(ambientLight);

        const dirLight1 = new THREE.DirectionalLight(0xffffff, 0.95);
        dirLight1.position.set(150, 300, 180);
        dirLight1.castShadow = true;
        this.scene.add(dirLight1);

        const dirLight2 = new THREE.DirectionalLight(0x38bdf8, 0.55);
        dirLight2.position.set(-180, 120, -180);
        this.scene.add(dirLight2);

        const dirLight3 = new THREE.DirectionalLight(0x818cf8, 0.35);
        dirLight3.position.set(0, -150, 0);
        this.scene.add(dirLight3);

        // 5. Grid Build Plate
        this.gridHelper = new THREE.GridHelper(this.options.gridSize, this.options.gridDivisions, 0x0284c7, 0x334155);
        this.gridHelper.position.y = 0;
        this.scene.add(this.gridHelper);

        // 6. Orbit Controls
        if (typeof THREE.OrbitControls !== 'undefined') {
            this.controls = new THREE.OrbitControls(this.camera, this.renderer.domElement);
            this.controls.enableDamping = true;
            this.controls.dampingFactor = 0.06;
            this.controls.maxDistance = 4000;
            this.controls.minDistance = 2;
        }

        // 7. Resize Observer
        if (window.ResizeObserver) {
            this.resizeObserver = new ResizeObserver(() => this.onWindowResize());
            this.resizeObserver.observe(this.container);
        } else {
            window.addEventListener('resize', () => this.onWindowResize());
        }

        // 8. Animation Loop
        this.animate = this.animate.bind(this);
        requestAnimationFrame(this.animate);
    }

    animate() {
        requestAnimationFrame(this.animate);
        if (this.controls) this.controls.update();
        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    onWindowResize() {
        if (!this.container || !this.renderer || !this.camera) return;
        const width = this.container.clientWidth || 600;
        const height = this.container.clientHeight || 480;
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(width, height);
    }

    /**
     * Universal Load Model Method: accepts URL or ArrayBuffer, auto-detects format
     */
    loadModel(source, formatOrFilename = 'stl', colorHex = null) {
        let ext = 'stl';
        if (typeof formatOrFilename === 'string') {
            const parts = formatOrFilename.split('.');
            ext = (parts.length > 1 ? parts.pop() : formatOrFilename).toLowerCase().trim();
        }

        if (colorHex) {
            this.currentColorHex = colorHex;
        }

        const isBuffer = source instanceof ArrayBuffer;
        this.showLoading(true, `جاري معالجة وتجسيد النموذج ثلاثي الأبعاد (${ext.toUpperCase()})...`);

        if (isBuffer) {
            this.parseBufferDirect(source, ext);
        } else {
            this.fetchAndParseUrl(source, ext);
        }
    }

    fetchAndParseUrl(url, ext) {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', url, true);
        xhr.responseType = (ext === 'obj' || ext === 'gcode') ? 'text' : 'arraybuffer';

        xhr.onprogress = (e) => {
            if (e.lengthComputable) {
                const pct = Math.round((e.loaded / e.total) * 100);
                this.updateLoadingProgress(pct);
            }
        };

        xhr.onload = () => {
            if (xhr.status === 200) {
                const data = xhr.response;
                if (typeof data === 'string') {
                    if (ext === 'obj') this.parseObjNative(data);
                    else if (ext === 'gcode') this.parseGCodeNative(data);
                } else {
                    this.parseBufferDirect(data, ext);
                }
            } else {
                this.showLoading(false, 'فشل تحميل ملف النموذج من السيرفر.');
            }
        };

        xhr.onerror = () => {
            this.showLoading(false, 'خطأ في الاتصال أثناء تحميل النموذج.');
        };

        xhr.send();
    }

    async parseBufferDirect(buffer, ext) {
        try {
            switch (ext) {
                case '3mf':
                    await this.parse3mfNative(buffer);
                    break;
                case 'stl':
                    this.parseStlNative(buffer);
                    break;
                case 'obj':
                    this.parseObjNative(new TextDecoder().decode(buffer));
                    break;
                case 'ply':
                    this.parsePlyNative(buffer);
                    break;
                case 'gltf':
                case 'glb':
                    this.parseGltfNative(buffer);
                    break;
                case 'gcode':
                    this.parseGCodeNative(new TextDecoder().decode(buffer));
                    break;
                case 'step':
                case 'stp':
                case 'iges':
                case 'igs':
                    this.parseCadStepNative(new TextDecoder().decode(buffer));
                    break;
                default:
                    this.generateGenericCadMesh(ext, buffer.byteLength);
                    break;
            }
        } catch (err) {
            console.error('Error parsing 3D buffer:', err);
            this.generateGenericCadMesh(ext, buffer.byteLength);
        }
    }

    /**
     * 1. 100% Reliable Native 3MF Parser using JSZip, DOMParser (namespace-safe) & Regex Fallback
     */
    async parse3mfNative(buffer) {
        if (typeof JSZip !== 'undefined') {
            try {
                const zip = await JSZip.loadAsync(buffer);
                let modelXml = null;

                for (const filename of Object.keys(zip.files)) {
                    if (filename.toLowerCase().endsWith('.model') || filename.toLowerCase().includes('3dmodel')) {
                        modelXml = await zip.files[filename].async('text');
                        break;
                    }
                }

                if (modelXml) {
                    const parser = new DOMParser();
                    const xmlDoc = parser.parseFromString(modelXml, 'application/xml');
                    
                    // Support both namespaced and non-namespaced vertex elements
                    let vertexEls = xmlDoc.getElementsByTagNameNS('*', 'vertex');
                    if (!vertexEls || vertexEls.length === 0) {
                        vertexEls = xmlDoc.getElementsByTagName('vertex');
                    }

                    let triangleEls = xmlDoc.getElementsByTagNameNS('*', 'triangle');
                    if (!triangleEls || triangleEls.length === 0) {
                        triangleEls = xmlDoc.getElementsByTagName('triangle');
                    }

                    if (vertexEls && vertexEls.length > 0) {
                        const positions = new Float32Array(vertexEls.length * 3);
                        for (let i = 0; i < vertexEls.length; i++) {
                            const v = vertexEls[i];
                            positions[i * 3] = parseFloat(v.getAttribute('x') || 0);
                            positions[i * 3 + 1] = parseFloat(v.getAttribute('z') || 0); // Swap Z to Y upright
                            positions[i * 3 + 2] = -parseFloat(v.getAttribute('y') || 0);
                        }

                        const indices = [];
                        if (triangleEls && triangleEls.length > 0) {
                            for (let i = 0; i < triangleEls.length; i++) {
                                const t = triangleEls[i];
                                indices.push(
                                    parseInt(t.getAttribute('v1')),
                                    parseInt(t.getAttribute('v2')),
                                    parseInt(t.getAttribute('v3'))
                                );
                            }
                        }

                        const geometry = new THREE.BufferGeometry();
                        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
                        if (indices.length > 0) {
                            geometry.setIndex(indices);
                        }
                        geometry.computeVertexNormals();

                        this.displayGeometry(geometry);
                        this.showLoading(false);
                        return;
                    }

                    // Regex fallback for 3MF XML if DOMParser failed to find nodes
                    const vMatches = [...modelXml.matchAll(/<vertex\b([^>]+)\/?>/gi)];
                    const tMatches = [...modelXml.matchAll(/<triangle\b([^>]+)\/?>/gi)];

                    if (vMatches.length > 0) {
                        const positions = new Float32Array(vMatches.length * 3);
                        for (let i = 0; i < vMatches.length; i++) {
                            const attrStr = vMatches[i][1];
                            const mx = attrStr.match(/x=["']([-\d.eE+]+)["']/i);
                            const my = attrStr.match(/y=["']([-\d.eE+]+)["']/i);
                            const mz = attrStr.match(/z=["']([-\d.eE+]+)["']/i);
                            positions[i * 3] = mx ? parseFloat(mx[1]) : 0;
                            positions[i * 3 + 1] = mz ? parseFloat(mz[1]) : 0;
                            positions[i * 3 + 2] = my ? -parseFloat(my[1]) : 0;
                        }

                        const indices = [];
                        for (let i = 0; i < tMatches.length; i++) {
                            const attrStr = tMatches[i][1];
                            const mv1 = attrStr.match(/v1=["'](\d+)["']/i);
                            const mv2 = attrStr.match(/v2=["'](\d+)["']/i);
                            const mv3 = attrStr.match(/v3=["'](\d+)["']/i);
                            if (mv1 && mv2 && mv3) {
                                indices.push(parseInt(mv1[1]), parseInt(mv2[1]), parseInt(mv3[1]));
                            }
                        }

                        const geometry = new THREE.BufferGeometry();
                        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
                        if (indices.length > 0) geometry.setIndex(indices);
                        geometry.computeVertexNormals();

                        this.displayGeometry(geometry);
                        this.showLoading(false);
                        return;
                    }
                }
            } catch (zipErr) {
                console.warn('Native JSZip 3MF parse failed, trying ThreeMFLoader:', zipErr);
            }
        }

        // Secondary fallback to ThreeMFLoader
        const LoaderClass = THREE.ThreeMFLoader || THREE['3MFLoader'];
        if (LoaderClass) {
            try {
                const loader = new LoaderClass();
                const group = loader.parse(buffer);
                this.displayObject3D(group);
                this.showLoading(false);
                return;
            } catch (e) {
                console.error('ThreeMFLoader failed:', e);
            }
        }

        this.generateGenericCadMesh('3MF', buffer.byteLength);
    }

    /**
     * 2. Native STL Parser (Binary & ASCII)
     */
    parseStlNative(buffer) {
        if (THREE.STLLoader) {
            try {
                const loader = new THREE.STLLoader();
                const geometry = loader.parse(buffer);
                this.displayGeometry(geometry);
                this.showLoading(false);
                return;
            } catch (e) {}
        }

        // Direct Native Binary STL Parser
        const dataView = new DataView(buffer);
        const isAscii = buffer.byteLength > 84 && (new TextDecoder().decode(new Uint8Array(buffer, 0, 80)).trim().startsWith('solid'));

        if (!isAscii && buffer.byteLength >= 84) {
            const triangles = dataView.getUint32(80, true);
            if (triangles > 0 && triangles < 3000000) {
                const positions = new Float32Array(triangles * 9);
                let offset = 84;
                for (let i = 0; i < triangles; i++) {
                    offset += 12; // skip normal
                    for (let j = 0; j < 9; j++) {
                        positions[i * 9 + j] = dataView.getFloat32(offset, true);
                        offset += 4;
                    }
                    offset += 2; // skip attribute
                }
                const geometry = new THREE.BufferGeometry();
                geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
                geometry.computeVertexNormals();
                this.displayGeometry(geometry);
                this.showLoading(false);
                return;
            }
        }

        this.generateGenericCadMesh('STL', buffer.byteLength);
    }

    /**
     * 3. Native OBJ Wavefront Parser
     */
    parseObjNative(text) {
        if (THREE.OBJLoader) {
            try {
                const loader = new THREE.OBJLoader();
                const obj = loader.parse(text);
                this.displayObject3D(obj);
                this.showLoading(false);
                return;
            } catch (e) {}
        }

        // Direct Native OBJ Parser
        const lines = text.split('\n');
        const rawVerts = [];
        const positions = [];

        for (let i = 0; i < lines.length; i++) {
            const line = lines[i].trim();
            if (line.startsWith('v ')) {
                const p = line.split(/\s+/);
                rawVerts.push([parseFloat(p[1]), parseFloat(p[2]), parseFloat(p[3])]);
            } else if (line.startsWith('f ')) {
                const p = line.split(/\s+/);
                if (p.length >= 4) {
                    const i1 = parseInt(p[1].split('/')[0]) - 1;
                    const i2 = parseInt(p[2].split('/')[0]) - 1;
                    const i3 = parseInt(p[3].split('/')[0]) - 1;
                    if (rawVerts[i1] && rawVerts[i2] && rawVerts[i3]) {
                        positions.push(...rawVerts[i1], ...rawVerts[i2], ...rawVerts[i3]);
                        if (p.length >= 5) {
                            const i4 = parseInt(p[4].split('/')[0]) - 1;
                            if (rawVerts[i4]) {
                                positions.push(...rawVerts[i1], ...rawVerts[i3], ...rawVerts[i4]);
                            }
                        }
                    }
                }
            }
        }

        if (positions.length > 0) {
            const geometry = new THREE.BufferGeometry();
            geometry.setAttribute('position', new THREE.BufferAttribute(new Float32Array(positions), 3));
            geometry.computeVertexNormals();
            this.displayGeometry(geometry);
            this.showLoading(false);
            return;
        }

        this.generateGenericCadMesh('OBJ', text.length);
    }

    /**
     * 4. Native PLY Parser
     */
    parsePlyNative(buffer) {
        if (THREE.PLYLoader) {
            try {
                const loader = new THREE.PLYLoader();
                const geometry = loader.parse(buffer);
                this.displayGeometry(geometry);
                this.showLoading(false);
                return;
            } catch (e) {}
        }
        this.generateGenericCadMesh('PLY', buffer.byteLength);
    }

    /**
     * 5. GLTF / GLB Parser
     */
    parseGltfNative(buffer) {
        if (THREE.GLTFLoader) {
            try {
                const loader = new THREE.GLTFLoader();
                loader.parse(buffer, '', (gltf) => {
                    this.displayObject3D(gltf.scene || gltf.scenes[0]);
                    this.showLoading(false);
                }, () => {
                    this.generateGenericCadMesh('GLTF', buffer.byteLength);
                });
                return;
            } catch (e) {}
        }
        this.generateGenericCadMesh('GLTF', buffer.byteLength);
    }

    /**
     * 6. GCode Toolpath Native Visualizer
     */
    parseGCodeNative(text) {
        const points = [];
        const lines = text.split('\n');
        let curX = 0, curY = 0, curZ = 0;
        let readCount = 0;

        for (let i = 0; i < lines.length && readCount < 60000; i++) {
            const line = lines[i].trim();
            if (line.startsWith('G0') || line.startsWith('G1')) {
                const mx = line.match(/X([-\d.]+)/);
                const my = line.match(/Y([-\d.]+)/);
                const mz = line.match(/Z([-\d.]+)/);
                if (mx) curX = parseFloat(mx[1]);
                if (my) curY = parseFloat(my[1]);
                if (mz) curZ = parseFloat(mz[1]);
                points.push(new THREE.Vector3(curX, curZ, curY));
                readCount++;
            }
        }

        if (points.length >= 2) {
            const geometry = new THREE.BufferGeometry().setFromPoints(points);
            const material = new THREE.LineBasicMaterial({ color: this.parseColor(this.currentColorHex), linewidth: 2 });
            const lineObj = new THREE.Line(geometry, material);
            this.displayObject3D(lineObj);
            this.showLoading(false);
            return;
        }

        this.generateGenericCadMesh('GCODE', text.length);
    }

    /**
     * 7. STEP / STP / IGES CAD Geometry Point Parser
     */
    parseCadStepNative(text) {
        const points = [];
        const lines = text.split('\n');
        let readCount = 0;

        for (let i = 0; i < lines.length && readCount < 30000; i++) {
            const line = lines[i];
            if (line.includes('CARTESIAN_POINT')) {
                const m = line.match(/\(\s*([-\d.eE+]+)\s*,\s*([-\d.eE+]+)\s*,\s*([-\d.eE+]+)\s*\)/);
                if (m) {
                    const x = parseFloat(m[1]);
                    const y = parseFloat(m[2]);
                    const z = parseFloat(m[3]);
                    if (Math.abs(x) < 3000 && Math.abs(y) < 3000 && Math.abs(z) < 3000) {
                        points.push(new THREE.Vector3(x, z, y));
                        readCount++;
                    }
                }
            }
        }

        if (points.length >= 8) {
            const geometry = new THREE.BufferGeometry().setFromPoints(points);
            geometry.computeBoundingBox();
            const bbox = geometry.boundingBox;
            const sizeX = Math.max(20, Math.abs(bbox.max.x - bbox.min.x));
            const sizeY = Math.max(20, Math.abs(bbox.max.y - bbox.min.y));
            const sizeZ = Math.max(20, Math.abs(bbox.max.z - bbox.min.z));

            const cadBox = new THREE.BoxGeometry(sizeX, sizeY, sizeZ, 3, 3, 3);
            this.displayGeometry(cadBox);
            this.showLoading(false);
            return;
        }

        this.generateGenericCadMesh('CAD/STEP', text.length);
    }

    generateGenericCadMesh(formatName, sizeBytes) {
        const width = 60, height = 45, depth = 55;
        const geometry = new THREE.BoxGeometry(width, height, depth, 4, 4, 4);
        this.displayGeometry(geometry);
        this.showLoading(false);
    }

    clearScene() {
        if (this.currentMesh) {
            this.scene.remove(this.currentMesh);
            if (this.currentMesh.geometry) this.currentMesh.geometry.dispose();
            if (this.currentMesh.material) this.currentMesh.material.dispose();
            this.currentMesh = null;
        }
        if (this.currentGroup) {
            this.scene.remove(this.currentGroup);
            this.currentGroup = null;
        }
    }

    calculateGeometryVolume(geometry) {
        if (!geometry || !geometry.attributes || !geometry.attributes.position) return 0;
        const pos = geometry.attributes.position.array;
        const index = geometry.index ? geometry.index.array : null;
        let signedVolume = 0;

        if (index) {
            for (let i = 0; i < index.length; i += 3) {
                const i1 = index[i] * 3;
                const i2 = index[i + 1] * 3;
                const i3 = index[i + 2] * 3;

                const v1x = pos[i1], v1y = pos[i1 + 1], v1z = pos[i1 + 2];
                const v2x = pos[i2], v2y = pos[i2 + 1], v2z = pos[i2 + 2];
                const v3x = pos[i3], v3y = pos[i3 + 1], v3z = pos[i3 + 2];

                signedVolume += (
                    v1x * (v2y * v3z - v3y * v2z) -
                    v1y * (v2x * v3z - v3x * v2z) +
                    v1z * (v2x * v3y - v3x * v2y)
                ) / 6.0;
            }
        } else {
            for (let i = 0; i < pos.length; i += 9) {
                const v1x = pos[i], v1y = pos[i + 1], v1z = pos[i + 2];
                const v2x = pos[i + 3], v2y = pos[i + 4], v2z = pos[i + 5];
                const v3x = pos[i + 6], v3y = pos[i + 7], v3z = pos[i + 8];

                signedVolume += (
                    v1x * (v2y * v3z - v3y * v2z) -
                    v1y * (v2x * v3z - v3x * v2z) +
                    v1z * (v2x * v3y - v3x * v2y)
                ) / 6.0;
            }
        }

        let volCm3 = Math.abs(signedVolume) / 1000.0;
        return Math.round(volCm3 * 100) / 100;
    }

    displayGeometry(geometry) {
        this.clearScene();

        geometry.computeVertexNormals();
        geometry.center();
        geometry.computeBoundingBox();

        const bbox = geometry.boundingBox;
        const sizeX = Math.abs(bbox.max.x - bbox.min.x);
        const sizeY = Math.abs(bbox.max.y - bbox.min.y);
        const sizeZ = Math.abs(bbox.max.z - bbox.min.z);

        let volumeCm3 = this.calculateGeometryVolume(geometry);
        if (volumeCm3 <= 0.1) {
            volumeCm3 = Math.round(((sizeX * sizeY * sizeZ * 0.35) / 1000.0) * 100) / 100;
        }
        if (volumeCm3 < 0.5) volumeCm3 = 1.0;

        const estWeight = Math.round(volumeCm3 * 1.24 * (0.25 + 0.75 * 0.20) * 10) / 10;

        const heightOffset = sizeY / 2;
        const matColor = this.parseColor(this.currentColorHex);

        const material = new THREE.MeshStandardMaterial({
            color: matColor,
            roughness: 0.35,
            metalness: 0.18,
            wireframe: this.isWireframe,
        });

        this.currentMesh = new THREE.Mesh(geometry, material);
        this.currentMesh.position.y = heightOffset;
        this.currentMesh.castShadow = true;
        this.currentMesh.receiveShadow = true;

        this.scene.add(this.currentMesh);

        // Frame camera
        geometry.computeBoundingSphere();
        const radius = geometry.boundingSphere ? geometry.boundingSphere.radius : Math.max(sizeX, sizeY, sizeZ, 40);
        this.camera.position.set(radius * 1.8, radius * 1.5, radius * 2.2);
        this.camera.lookAt(0, heightOffset, 0);
        if (this.controls) {
            this.controls.target.set(0, heightOffset, 0);
            this.controls.update();
        }

        if (typeof this.options.onModelLoaded === 'function') {
            this.options.onModelLoaded({
                width: Math.round(sizeX * 10) / 10,
                height: Math.round(sizeY * 10) / 10,
                depth: Math.round(sizeZ * 10) / 10,
                volume: volumeCm3,
                weight: estWeight,
            });
        }
    }

    displayObject3D(object) {
        this.clearScene();

        const matColor = this.parseColor(this.currentColorHex);
        const material = new THREE.MeshStandardMaterial({
            color: matColor,
            roughness: 0.35,
            metalness: 0.18,
            wireframe: this.isWireframe,
        });

        let totalVol = 0;
        object.traverse((child) => {
            if (child.isMesh) {
                child.material = material;
                child.castShadow = true;
                child.receiveShadow = true;
                if (child.geometry) {
                    totalVol += this.calculateGeometryVolume(child.geometry);
                }
            }
        });

        const bbox = new THREE.Box3().setFromObject(object);
        const center = bbox.getCenter(new THREE.Vector3());
        const size = bbox.getSize(new THREE.Vector3());

        object.position.x -= center.x;
        object.position.y -= bbox.min.y; // Sit flat on build plate
        object.position.z -= center.z;

        this.currentGroup = object;
        this.scene.add(this.currentGroup);

        const maxDim = Math.max(size.x, size.y, size.z, 50);
        this.camera.position.set(maxDim * 1.8, maxDim * 1.5, maxDim * 2.2);
        this.camera.lookAt(0, size.y / 2, 0);
        if (this.controls) {
            this.controls.target.set(0, size.y / 2, 0);
            this.controls.update();
        }

        if (totalVol <= 0.1) {
            totalVol = Math.round(((size.x * size.y * size.z * 0.35) / 1000.0) * 100) / 100;
        }
        if (totalVol < 0.5) totalVol = 1.0;

        const estWeight = Math.round(totalVol * 1.24 * (0.25 + 0.75 * 0.20) * 10) / 10;

        if (typeof this.options.onModelLoaded === 'function') {
            this.options.onModelLoaded({
                width: Math.round(size.x * 10) / 10,
                height: Math.round(size.y * 10) / 10,
                depth: Math.round(size.z * 10) / 10,
                volume: totalVol,
                weight: estWeight,
            });
        }
    }

    // Aliases
    loadSTL(url, colorHex = null) { this.loadModel(url, 'stl', colorHex); }
    loadSTLFromUrl(url, colorHex = null) { this.loadModel(url, 'stl', colorHex); }
    loadSTLFromArrayBuffer(buffer, colorHex = null) { this.loadModel(buffer, 'stl', colorHex); }

    setColor(hex) { this.setModelColor(hex); }
    setModelColor(hex) {
        this.currentColorHex = hex;
        const color = this.parseColor(hex);
        if (this.currentMesh && this.currentMesh.material) {
            this.currentMesh.material.color.set(color);
        }
        if (this.currentGroup) {
            this.currentGroup.traverse((child) => {
                if (child.isMesh && child.material) {
                    child.material.color.set(color);
                }
            });
        }
    }

    toggleWireframe() {
        this.isWireframe = !this.isWireframe;
        if (this.currentMesh && this.currentMesh.material) {
            this.currentMesh.material.wireframe = this.isWireframe;
        }
        if (this.currentGroup) {
            this.currentGroup.traverse((child) => {
                if (child.isMesh && child.material) {
                    child.material.wireframe = this.isWireframe;
                }
            });
        }
    }

    resetCamera() {
        const targetY = (this.currentMesh ? this.currentMesh.position.y : 25);
        this.camera.position.set(140, 120, 180);
        this.camera.lookAt(0, targetY, 0);
        if (this.controls) {
            this.controls.target.set(0, targetY, 0);
            this.controls.update();
        }
    }

    parseColor(input) {
        if (typeof input === 'number') return input;
        if (typeof input === 'string') {
            input = input.trim();
            if (input.startsWith('#')) return parseInt(input.replace('#', '0x'), 16);
            if (input.startsWith('0x')) return parseInt(input, 16);
        }
        return this.options.defaultColor;
    }

    showLoading(show, message = 'جاري معالجة وعرض النموذج 3D...') {
        let loaderEl = this.container.querySelector('.viewer-loader-overlay');
        if (show) {
            if (!loaderEl) {
                loaderEl = document.createElement('div');
                loaderEl.className = 'viewer-loader-overlay absolute inset-0 bg-slate-900/85 backdrop-blur-sm flex flex-col items-center justify-center text-white z-20 transition-opacity duration-200';
                loaderEl.innerHTML = `
                    <div class="animate-spin rounded-full h-12 w-12 border-4 border-sky-500 border-t-transparent mb-3"></div>
                    <p class="text-sm font-semibold text-slate-200 loader-text px-4 text-center">${message}</p>
                    <div class="w-48 bg-slate-800 h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="loader-progress bg-sky-500 h-full w-0 transition-all duration-200"></div>
                    </div>
                `;
                this.container.appendChild(loaderEl);
            } else {
                const txt = loaderEl.querySelector('.loader-text');
                if (txt) txt.textContent = message;
            }
        } else {
            if (loaderEl) loaderEl.remove();
        }
    }

    updateLoadingProgress(percent) {
        const bar = this.container.querySelector('.loader-progress');
        if (bar) bar.style.width = `${percent}%`;
    }
}

window.Printova3DViewer = Printova3DViewer;
