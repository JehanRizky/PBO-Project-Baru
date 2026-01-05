package com.studyzone.model;

public class DetailedRoom extends Room {
    private String description;
    private String facilities;
    private String imagePath;
    private String rules;
    private String schedule;

    // --- PASTI ADA INI (CONSTRUCTOR KOSONG) ---
    public DetailedRoom() {
        super();
    }
    // ------------------------------------------

    public DetailedRoom(String roomId, String name, String type, String location, int capacity, String status, 
                        String description, String facilities, String imagePath, String rules, String schedule) {
        super(roomId, name, type, location, capacity, status);
        this.description = description;
        this.facilities = facilities;
        this.imagePath = imagePath;
        this.rules = rules;
        this.schedule = schedule;
    }

    // Pastikan Getter & Setter Lengkap di bawah sini...
    public String getDescription() { return description; }
    public void setDescription(String description) { this.description = description; }
    
    public String getFacilities() { return facilities; }
    public void setFacilities(String facilities) { this.facilities = facilities; }
    
    public String getImagePath() { return imagePath; }
    public void setImagePath(String imagePath) { this.imagePath = imagePath; }
    
    public String getRules() { return rules; }
    public void setRules(String rules) { this.rules = rules; }
    
    public String getSchedule() { return schedule; }
    public void setSchedule(String schedule) { this.schedule = schedule; }
}