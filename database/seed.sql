-- Sample data. Menu names and prices are SAMPLES: confirm with the client before go-live.
INSERT INTO categories (id, name, sort_order) VALUES
 (1,'Waffle',1),(2,'Topping Tambahan',2),(3,'Minuman',3);

INSERT INTO menu_items (category_id,name,description,price,is_available) VALUES
 (1,'Waffle Original','Waffle rangup dengan mentega dan gula',3.00,1),
 (1,'Waffle Coklat','Waffle dengan sos coklat',4.00,1),
 (1,'Waffle Kaya','Waffle dengan kaya',4.00,1),
 (1,'Waffle Peanut Butter','Waffle dengan peanut butter',4.50,1),
 (1,'Waffle Cheese','Waffle dengan sos keju cair',5.00,1),
 (1,'Waffle Nutella','Waffle dengan Nutella',5.50,1),
 (2,'Tambah Aiskrim','Satu skop aiskrim vanila',1.50,1),
 (2,'Tambah Oreo','Serbuk Oreo',1.00,1),
 (2,'Tambah Pisang','Hirisan pisang segar',1.00,1),
 (3,'Air Mineral','500 ml',1.00,1),
 (3,'Milo Ais','Milo sejuk',2.50,1);

-- Default admin account (username: admin). The password is stated in README.md: CHANGE IT after first login.
INSERT INTO admins (username,password_hash) VALUES
 ('admin','$2y$10$Xrot0jvuYrtRaW6gy3FQJOQafVZEG7pqccXFy800mJs24QZfN2Mtq');

INSERT INTO settings (name,value) VALUES
 ('shop_open','1'),
 ('open_time','10:00'),
 ('close_time','22:00');
