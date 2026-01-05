package com.studyzone.manager;

import com.studyzone.config.DatabaseHelper;
import com.studyzone.model.DetailedRoom;
import com.studyzone.model.Room;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.util.ArrayList;
import java.util.List;

public class RoomManager {
    private static RoomManager instance = new RoomManager();
    private RoomManager() {}
    public static RoomManager getInstance() { return instance; }

    // 1. AMBIL SEMUA DATA
    public List<Room> getAllRooms() {
        List<Room> list = new ArrayList<>();
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement("SELECT * FROM rooms");
             ResultSet rs = stmt.executeQuery()) {
            while (rs.next()) {
                list.add(new Room(
                    rs.getString("room_id"), rs.getString("name"), rs.getString("type"),
                    rs.getString("location"), rs.getInt("capacity"), rs.getString("status")
                ));
            }
        } catch (Exception e) { e.printStackTrace(); }
        return list;
    }

    // 2. AMBIL DETAIL
    public Room getRoomById(String id) {
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement("SELECT * FROM rooms WHERE room_id = ?")) {
            stmt.setString(1, id);
            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return new DetailedRoom(
                    rs.getString("room_id"), rs.getString("name"), rs.getString("type"),
                    rs.getString("location"), rs.getInt("capacity"), rs.getString("status"),
                    rs.getString("description"), rs.getString("facilities"),
                    rs.getString("image_path"), rs.getString("rules"), rs.getString("schedule")
                );
            }
        } catch (Exception e) { e.printStackTrace(); }
        return null;
    }

    // 3. TAMBAH DATA BARU (BARU)
    public boolean addRoom(DetailedRoom r) {
        // Buat ID Otomatis (contoh: R + Angka Acak)
        String newId = "R" + (System.currentTimeMillis() % 100000); 
        String sql = "INSERT INTO rooms (room_id, name, type, location, capacity, status, schedule, facilities, description, rules, image_path) VALUES (?,?,?,?,?,?,?,?,?,?,?)";
        
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setString(1, newId);
            stmt.setString(2, r.getName());
            stmt.setString(3, r.getType());
            stmt.setString(4, r.getLocation());
            stmt.setInt(5, r.getCapacity());
            stmt.setString(6, r.getStatus());
            stmt.setString(7, r.getSchedule());
            stmt.setString(8, r.getFacilities());
            stmt.setString(9, r.getDescription());
            stmt.setString(10, r.getRules());
            stmt.setString(11, "default.jpg"); // Gambar default
            return stmt.executeUpdate() > 0;
        } catch (Exception e) { e.printStackTrace(); return false; }
    }

    // 4. UPDATE DATA (BARU)
    public boolean updateRoom(String id, DetailedRoom r) {
        String sql = "UPDATE rooms SET name=?, type=?, location=?, capacity=?, status=?, schedule=?, facilities=?, description=?, rules=? WHERE room_id=?";
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setString(1, r.getName());
            stmt.setString(2, r.getType());
            stmt.setString(3, r.getLocation());
            stmt.setInt(4, r.getCapacity());
            stmt.setString(5, r.getStatus());
            stmt.setString(6, r.getSchedule());
            stmt.setString(7, r.getFacilities());
            stmt.setString(8, r.getDescription());
            stmt.setString(9, r.getRules());
            stmt.setString(10, id);
            return stmt.executeUpdate() > 0;
        } catch (Exception e) { e.printStackTrace(); return false; }
    }

    // 5. HAPUS DATA (BARU)
    public boolean deleteRoom(String id) {
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement("DELETE FROM rooms WHERE room_id=?")) {
            stmt.setString(1, id);
            return stmt.executeUpdate() > 0;
        } catch (Exception e) { e.printStackTrace(); return false; }
    }
    
    // 6. FITUR GUNAKAN RUANGAN (Update Status + Catat History)
    public boolean useRoom(String roomId, String userName) {
        // A. Ubah status ruangan jadi "In Use"
        String sqlUpdate = "UPDATE rooms SET status = 'In Use' WHERE room_id = ?";
        // B. Catat di tabel history
        String sqlHistory = "INSERT INTO history (room_id, user_name, action) VALUES (?, ?, 'Mulai')";
        
        try (Connection conn = DatabaseHelper.getConnection()) {
            conn.setAutoCommit(false); // Biar aman (transaksi)
            
            try (PreparedStatement stmt1 = conn.prepareStatement(sqlUpdate);
                 PreparedStatement stmt2 = conn.prepareStatement(sqlHistory)) {
                
                // Jalankan Update
                stmt1.setString(1, roomId);
                stmt1.executeUpdate();
                
                // Jalankan History
                stmt2.setString(1, roomId);
                stmt2.setString(2, userName);
                stmt2.executeUpdate();
                
                conn.commit(); // Simpan permanen
                return true;
            } catch (Exception e) {
                conn.rollback(); // Batalkan jika error
                e.printStackTrace();
                return false;
            }
        } catch (Exception e) { e.printStackTrace(); return false; }
    }

    // 7. FITUR SELESAI GUNAKAN (Update Status + Catat History)
    public boolean finishRoom(String roomId, String userName) {
        String sqlUpdate = "UPDATE rooms SET status = 'Available' WHERE room_id = ?";
        String sqlHistory = "INSERT INTO history (room_id, user_name, action) VALUES (?, ?, 'Selesai')";
        
        try (Connection conn = DatabaseHelper.getConnection()) {
            conn.setAutoCommit(false);
            
            try (PreparedStatement stmt1 = conn.prepareStatement(sqlUpdate);
                 PreparedStatement stmt2 = conn.prepareStatement(sqlHistory)) {
                
                stmt1.setString(1, roomId);
                stmt1.executeUpdate();
                
                stmt2.setString(1, roomId);
                stmt2.setString(2, userName);
                stmt2.executeUpdate();
                
                conn.commit();
                return true;
            } catch (Exception e) {
                conn.rollback();
                e.printStackTrace();
                return false;
            }
        } catch (Exception e) { e.printStackTrace(); return false; }
    }
    
    // 8. AMBIL HISTORY (Untuk ditampilkan di Detail)
    public List<String[]> getHistory(String roomId) {
        List<String[]> list = new ArrayList<>();
        // Ambil 5 riwayat terakhir
        String sql = "SELECT * FROM history WHERE room_id = ? ORDER BY timestamp DESC LIMIT 5";
        
        try (Connection conn = DatabaseHelper.getConnection();
             PreparedStatement stmt = conn.prepareStatement(sql)) {
            stmt.setString(1, roomId);
            ResultSet rs = stmt.executeQuery();
            
            while(rs.next()) {
                // Kita simpan sebagai Array String sederhana: [Tanggal, Jam, User]
                String rawDate = rs.getString("timestamp"); // Contoh: 2023-12-31 10:00:00
                String[] parts = rawDate.split(" ");
                String action = rs.getString("action") + " oleh " + rs.getString("user_name");
                
                list.add(new String[]{ parts[0], parts[1], action }); 
            }
        } catch (Exception e) { e.printStackTrace(); }
        return list;
    }
}