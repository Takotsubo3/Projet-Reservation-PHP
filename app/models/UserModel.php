<?php
class UserModel extends Bdd
{

 public function __construct()
 {
  parent::__construct();
 }

 public function checkMailExist(string $email): bool{
    $users = $this->co->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $users->setFetchMode(PDO::FETCH_CLASS, 'User');
    $users->execute([
     'email' => $email
    ]);
    $result = $users->fetch();
    if ($result) {
        return true;
    }else{
        return false;
    }
}

public function logUser(string $email) {
    $query = $this->co->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $query->setFetchMode(PDO::FETCH_ASSOC);
    $query->execute(['email' => $email]);

    $user = $query->fetch();
    
      if ($user) {
        return $user;
    }else{
        return null;
    }
}


  public function createUser(string $prenom, string $nom, string $email, string $motdepasse): bool {

    $check = $this->co->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);

    if ($check->fetch()) {
        return false; 
    }

    $hashedPassword = password_hash($motdepasse, PASSWORD_DEFAULT);

    $query = $this->co->prepare('INSERT INTO users (prenom, nom, email, motdepasse)VALUES (:prenom, :nom, :email, :motdepasse)');

    return $query->execute([
        'prenom' => $prenom,
        'nom' => $nom,
        'email' => $email,
        'motdepasse' => $hashedPassword
    ]);
}


  public function getAllUsers(): array{
    $users = $this->co->prepare('SELECT id, nom, prenom, email, role FROM users');
    $users->execute();

    return $users->fetchAll(PDO::FETCH_ASSOC);
  }
}
