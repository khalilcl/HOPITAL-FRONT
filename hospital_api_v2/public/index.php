<?php
// Autoriser les appels CORS


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../src/functions.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_uri();
$base = dirname($_SERVER['SCRIPT_NAME']);
$path = $uri;
if ($base !== '/' && strpos($uri, $base) === 0) {
    $path = substr($uri, strlen($base));
}
$path = trim($path, '/');
$segments = $path === '' ? [] : explode('/', $path);

// Only respond under /api
if (count($segments) === 0 || $segments[0] !== 'api') {
    if ($method === 'GET') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['service'=>'Hospital API v2','version'=>'1.0']);
        exit;
    }
    json_response(['error'=>'Not Found'],404);
}
array_shift($segments); // remove 'api'
$input = get_json_input();

// POST /api/register
if ($method === 'POST' && count($segments) === 1 && $segments[0] === 'register') {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    $prenom = trim($input['prenom'] ?? '');
    $nom = trim($input['nom'] ?? '');
    $phone = trim($input['phone'] ?? '');
    if (!$email || strlen($password) < 6 || empty($prenom) || empty($nom)) {
        json_response(['error'=>'Invalide: email, password (>=4), prenom, nom sont requis'],400);
    }
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) json_response(['error'=>'Email existe deja'],400);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $token = generate_token();
    $stmt = $pdo->prepare('INSERT INTO users (email,password,prenom,nom,phone,role,api_token) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$email,$hash,$prenom,$nom,$phone,'patient',$token]);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Inscription reussie','user'=>['id'=>$id,'email'=>$email,'prenom'=>$prenom,'nom'=>$nom],'api_token'=>$token],201);
}

// POST /api/register/admin
if ($method === 'POST' && count($segments) === 2 && $segments[0] === 'register' && $segments[1] === 'admin') {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    $prenom = trim($input['prenom'] ?? '');
    $nom = trim($input['nom'] ?? '');
    $phone = trim($input['phone'] ?? '');
    if (!$email || strlen($password) < 6 || empty($prenom) || empty($nom)) {
        json_response(['error'=>'Invalide: email, password (>=4), prenom, nom sont requis'],400);
    }
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) json_response(['error'=>'Email existe deja'],400);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $token = generate_token();
    $stmt = $pdo->prepare('INSERT INTO users (email,password,prenom,nom,phone,role,api_token) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$email,$hash,$prenom,$nom,$phone,'admin',$token]);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Inscription reussie','user'=>['id'=>$id,'email'=>$email,'prenom'=>$prenom,'nom'=>$nom],'api_token'=>$token],201);
}

// POST /api/login
if ($method === 'POST' && count($segments) === 1 && $segments[0] === 'login') {
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    if (!$email || !$password) json_response(['error'=>'email & password required'],400);
    $stmt = $pdo->prepare('SELECT id,password,role,prenom,nom FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$u || !password_verify($password, $u['password'])) {
        json_response(['error'=>'Invalid credentials'],401);
    }
    $token = generate_token();
    $stmt = $pdo->prepare('UPDATE users SET api_token = ? WHERE id = ?');
    $stmt->execute([$token, $u['id']]);
    json_response(['message'=>'Logged in','api_token'=>$token,'user'=>['id'=>$u['id'],'email'=>$email,'full_name'=>$u['prenom'] .' '. $u['nom'],'role'=>$u['role']]],200);
}

// POST /api/doctors (create doctor) - admin only
if ($method === 'POST' && count($segments) === 1 && $segments[0] === 'doctors') {

    $auth = auth_middleware($pdo);
    require_role($auth, ['admin']);
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    $prenom = trim($input['prenom'] ?? '');
    $nom = trim($input['nom'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $specialite = trim($input['specialite'] ?? '');
    if (!$email || strlen($password) < 6 || empty($prenom) || empty($nom)) {
        json_response(['error'=>'Invalide: email, password (>=4), prenom, nom, specialite sont requis'],400);
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) json_response(['error'=>'Email existe deja'],400);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $token = generate_token();
    $stmt = $pdo->prepare('INSERT INTO users (email,password,prenom, nom, specialite, phone,role,api_token) VALUES (?,?,?,?,?,?,?,?)');
    $stmt->execute([$email,$hash,$prenom, $nom, $specialite, $phone, 'doctor',$token]);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Doctor created','doctor'=>['id'=>$id,'email'=>$email,'full_name'=>$prenom .' '. $nom, 'specialite'=>$specialite],'api_token'=>$token],201);
}

// GET /api/doctors
if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'doctors') {
    $stmt = $pdo->query('SELECT id,email,concat (prenom, " ", nom) as full_name,phone,specialite,created_at FROM users WHERE role = "doctor"');
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach($doctors as &$d) {
        $sstmt = $pdo->prepare('SELECT id,weekday,start_time,end_time FROM schedules WHERE doctor_id = ?');
        $sstmt->execute([$d['id']]);
        $d['schedules'] = $sstmt->fetchAll(PDO::FETCH_ASSOC);
    }
    json_response(['doctors'=>$doctors],200);
}


// POST /api/admin (create admin) - admin only
if ($method === 'POST' && count($segments) === 1 && $segments[0] === 'admins') {

    $auth = auth_middleware($pdo);
    require_role($auth, ['admin']);
    $email = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $input['password'] ?? '';
    $prenom = trim($input['prenom'] ?? '');
    $nom = trim($input['nom'] ?? '');
    $phone = trim($input['phone'] ?? '');
    if (!$email || strlen($password) < 6 || empty($prenom) || empty($nom)) {
        json_response(['error'=>'Invalide: email, password (>=4), prenom, nom sont requis'],400);
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) json_response(['error'=>'Email existe deja'],400);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $token = generate_token();
    $stmt = $pdo->prepare('INSERT INTO users (email,password,prenom, nom, phone,role,api_token) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$email,$hash,$prenom, $nom, $phone, 'admin',$token]);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Doctor created','doctor'=>['id'=>$id,'email'=>$email,'full_name'=>$prenom .' '. $nom],'api_token'=>$token],201);
}

// GET /api/admin
if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'admins') {
    $stmt = $pdo->query('SELECT id,email,concat (prenom, " ", nom) as full_name,phone,created_at FROM users WHERE role = "admin"');
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['admins'=>$admins],200);
}

// GET /api/patient
if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'patients') {
    $stmt = $pdo->query('SELECT id,email,concat (prenom, " ", nom) as full_name,phone,created_at FROM users WHERE role = "patient"');
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['patients'=>$patients],200);
}

// POST /api/doctors/{id}/schedules  - doctor or admin can create schedules for themselves (admin for any)
if ($method === 'POST' && count($segments) === 3 && $segments[0] === 'doctors' && $segments[2] === 'schedules') {
    $doctorId = (int)$segments[1];
    $auth = auth_middleware($pdo);
    if ($auth['role'] === 'doctor' && $auth['id'] != $doctorId) {
        json_response(['error'=>'Forbidden to modify other doctor schedules'],403);
    }
    if (!in_array($auth['role'], ['doctor','admin'])) json_response(['error'=>'Forbidden'],403);
    $weekday = isset($input['weekday']) ? (int)$input['weekday'] : null;
    $start = $input['start_time'] ?? null;
    $end = $input['end_time'] ?? null;
    if ($weekday === null || !is_int($weekday) || $weekday < 0 || $weekday > 6 || !$start || !$end) {
        json_response(['error'=>'Invalid schedule input (weekday:0-6, start_time, end_time)'],400);
    }
    $t1 = DateTime::createFromFormat('H:i', $start);
    $t2 = DateTime::createFromFormat('H:i', $end);
    if (!$t1 || !$t2 || $t1 >= $t2) json_response(['error'=>'Invalid times'],400);
    $stmt = $pdo->prepare('INSERT INTO schedules (doctor_id,weekday,start_time,end_time) VALUES (?,?,?,?)');
    $stmt->execute([$doctorId,$weekday,$t1->format('H:i:s'),$t2->format('H:i:s')]);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Schedule created','schedule'=>['id'=>$id,'doctor_id'=>$doctorId,'weekday'=>$weekday,'start_time'=>$t1->format('H:i:s'),'end_time'=>$t2->format('H:i:s')]],201);
}

// GET /api/schedules?doctor_id=...
if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'schedules') {
    $doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : null;
    if (!$doctorId) json_response(['error'=>'doctor_id required'],400);
    $stmt = $pdo->prepare('SELECT id,weekday,start_time,end_time FROM schedules WHERE doctor_id = ?');
    $stmt->execute([$doctorId]);
    $s = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['schedules'=>$s]);
}

// POST /api/appointments  - patient books appointment
if ($method === 'POST' && count($segments) === 1 && $segments[0] === 'appointments') {
    $auth = auth_middleware($pdo);
    require_role($auth, ['patient']);
    $doctor_id = isset($input['medecin']) ? (int)$input['medecin'] : null;
    $jour = $input['jour'] ?? null;
    $heure = $input['heure'] ?? null;
    if (!$doctor_id || !$jour || !$heure) json_response(['error'=>'Les champs jour, heure & et medecin sont obligatoire'],400);
    $d = $jour . ' ' . $heure;
    //    if (!$d) $d = DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
    //    if (!$d) json_response(['error'=>'Invalid datetime format, use YYYY-MM-DD HH:MM'],400);
    //    if ($d < new DateTime()) json_response(['error'=>'Cannot book in the past'],400);
    $stmt = $pdo->prepare('SELECT id FROM users WHERE id = ? AND role = "doctor"');
    $stmt->execute([$doctor_id]);
    if (!$stmt->fetch()) json_response(['error'=>'Medecin introuvable'],404);
    //$astmt = $pdo->prepare('SELECT id FROM appointments WHERE doctor_id = ? AND appointment_datetime = ? AND status != "cancelled"');
    //$astmt->execute([$doctor_id, $d->format('Y-m-d H:i:s')]);
    //if ($astmt->fetch()) json_response(['error'=>'Time slot already booked'],409);
    $stmt = $pdo->prepare('INSERT INTO appointments (user_id,doctor_id,jour,status) VALUES (?,?,?,?)');
    $stmt->execute([$auth['id'],$doctor_id,$d,'nouveau']);
    $id = $pdo->lastInsertId();
    json_response(['message'=>'Operation reussi','appointment'=>['id'=>$id,'doctor_id'=>$doctor_id,'jour'=>$d,'status'=>'nouveau']],201);
}

// GET /api/appointments  - list appointments (patient: own; doctor: for their patients; admin: all)
if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'appointments') {
    $auth = auth_middleware($pdo);
    if ($auth['role'] === 'patient') {
        $stmt = $pdo->prepare('SELECT concat(pat.prenom, " ", pat.nom) as patient, concat(med.prenom, " ", med.nom) as medecin, a.jour, a.status
                                     FROM appointments a 
                                     INNER JOIN users med ON med.id=a.doctor_id
                                     INNER JOIN users pat ON pat.id=a.user_id
                                     WHERE a.user_id = ? ORDER BY a.id DESC');
        $stmt->execute([$auth['id']]);
    } elseif ($auth['role'] === 'doctor') {
        $stmt = $pdo->prepare('SELECT concat(pat.prenom, " ", pat.nom) as patient, concat(med.prenom, " ", med.nom) as medecin, a.jour, a.status
                                     FROM appointments a 
                                     INNER JOIN users med ON med.id=a.doctor_id
                                     INNER JOIN users pat ON pat.id=a.user_id
                                     WHERE a.doctor_id = ? ORDER BY a.id DESC');
        $stmt->execute([$auth['id']]);
    } else {
        $stmt = $pdo->query('SELECT concat(pat.prenom, " ", pat.nom) as patient, concat(med.prenom, " ", med.nom) as medecin, a.jour, a.status
                                     FROM appointments a 
                                     INNER JOIN users med ON med.id=a.doctor_id
                                     INNER JOIN users pat ON pat.id=a.user_id
                                     ORDER BY a.id DESC');
    }
    $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['appointments'=>$apps]);
}

// POST /api/appointments/{id}/validate  - doctor or admin can confirm appointment
if ($method === 'POST' && count($segments) === 3 && $segments[0] === 'appointments' && $segments[2] === 'validate') {
    $auth = auth_middleware($pdo);
    $appointmentId = (int)$segments[1];
    $stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = ?');
    $stmt->execute([$appointmentId]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$app) json_response(['error'=>'Appointment not found'],404);
    if ($auth['role'] === 'doctor' && $auth['id'] != $app['doctor_id']) {
        json_response(['error'=>'Forbidden'],403);
    }
    if (!in_array($auth['role'], ['doctor','admin'])) json_response(['error'=>'Forbidden'],403);
    $ustmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
    $ustmt->execute(['confirmed',$appointmentId]);
    json_response(['message'=>'Appointment confirmed','appointment_id'=>$appointmentId]);
}

// POST /api/appointments/{id}/cancel  - patient (owner) or doctor/admin can cancel
if ($method === 'POST' && count($segments) === 3 && $segments[0] === 'appointments' && $segments[2] === 'cancel') {
    $auth = auth_middleware($pdo);
    $appointmentId = (int)$segments[1];
    $stmt = $pdo->prepare('SELECT * FROM appointments WHERE id = ?');
    $stmt->execute([$appointmentId]);
    $app = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$app) json_response(['error'=>'Appointment not found'],404);
    if ($auth['role'] === 'patient' && $auth['id'] != $app['user_id']) json_response(['error'=>'Forbidden'],403);
    if ($auth['role'] === 'doctor' && $auth['id'] != $app['doctor_id']) json_response(['error'=>'Forbidden'],403);
    $ustmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
    $ustmt->execute(['cancelled',$appointmentId]);
    json_response(['message'=>'Appointment cancelled','appointment_id'=>$appointmentId]);
}

json_response(['error'=>'Not Found'],404);
