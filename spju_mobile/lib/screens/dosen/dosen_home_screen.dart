import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../../providers/auth_provider.dart';
import '../../providers/jadwal_provider.dart';
import '../../providers/notifikasi_provider.dart';
import '../../core/services/notification_service.dart';

// Tabs
import 'tabs/dosen_dashboard_tab.dart';
import 'tabs/mengajar_tab.dart';
import 'tabs/mengawas_tab.dart';
import 'tabs/dosen_profil_tab.dart';

// Screens
import 'notifikasi_dosen_screen.dart';

class DosenHomeScreen extends StatefulWidget {
  const DosenHomeScreen({super.key});

  @override
  State<DosenHomeScreen> createState() => _DosenHomeScreenState();
}

class _DosenHomeScreenState extends State<DosenHomeScreen> with WidgetsBindingObserver {
  int _currentIndex = 0;

  final List<Widget> _tabs = const [
    DosenDashboardTab(),
    DosenJadwalMengajarTab(),
    DosenJadwalMengawasTab(),
    DosenProfilTab(),
  ];

  final List<String> _titles = const [
    'SPJU Dosen',
    'Jadwal Mengajar',
    'Jadwal Pengawasan',
    'Profil Dosen',
  ];

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _initializeDosenData();
    });
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      _checkForNewNotifications();
    }
  }

  void _initializeDosenData() {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final token = authProvider.token ?? '';
    if (token.isNotEmpty) {
      Provider.of<JadwalProvider>(context, listen: false)
          .fetchDosenJadwalMengajar(token);
      Provider.of<JadwalProvider>(context, listen: false)
          .fetchDosenJadwalMengawas(token);
      _checkForNewNotifications();
    }
  }

  Future<void> _checkForNewNotifications() async {
    final authProvider = Provider.of<AuthProvider>(context, listen: false);
    final token = authProvider.token ?? '';
    if (token.isEmpty) return;

    final notifikasiProvider = Provider.of<NotifikasiProvider>(context, listen: false);

    // Hold previous list of IDs
    final previousIds = notifikasiProvider.notifList.map((n) => n.id).toSet();

    // Fetch latest notifications
    try {
      await notifikasiProvider.fetchDosenNotifikasi(token);
      await notifikasiProvider.fetchDosenUnreadCount(token);
    } catch (_) {
      // Fail silently for background checks to avoid disruptive errors
      return;
    }

    // Retrieve shown notifications list
    final prefs = await SharedPreferences.getInstance();
    final List<String> shownNotificationIdsStr = prefs.getStringList('shown_notification_ids') ?? [];
    final Set<int> shownIds = shownNotificationIdsStr.map(int.parse).toSet();

    // Find new notifications
    final newNotifications = notifikasiProvider.notifList.where((n) {
      // Show notification if:
      // 1. It hasn't been shown locally yet.
      // 2. It wasn't in the previous list OR is unread and not yet marked shown.
      return !shownIds.contains(n.id) && !previousIds.contains(n.id) && !n.sudahDibaca;
    }).toList();

    if (newNotifications.isNotEmpty) {
      final notificationService = NotificationService();
      for (final notif in newNotifications) {
        await notificationService.showLocalNotification(notif.judul, notif.pesan);
        shownIds.add(notif.id);
      }

      // Sync SharedPreferences
      await prefs.setStringList(
        'shown_notification_ids',
        shownIds.map((id) => id.toString()).toList(),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final notifikasiProvider = Provider.of<NotifikasiProvider>(context);
    final unreadCount = notifikasiProvider.unreadCount;

    return Scaffold(
      appBar: AppBar(
        title: Text(_titles[_currentIndex]),
        backgroundColor: const Color(0xff1E3A5F),
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: Stack(
              children: [
                const Icon(Icons.notifications, size: 28),
                if (unreadCount > 0)
                  Positioned(
                    right: 0,
                    top: 0,
                    child: Container(
                      padding: const EdgeInsets.all(2),
                      decoration: BoxDecoration(
                        color: Colors.red,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      constraints: const BoxConstraints(
                        minWidth: 16,
                        minHeight: 16,
                      ),
                      child: Text(
                        unreadCount > 99 ? '99+' : '$unreadCount',
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 9,
                          fontWeight: FontWeight.bold,
                        ),
                        textAlign: TextAlign.center,
                      ),
                    ),
                  ),
              ],
            ),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(
                  builder: (context) => const DosenNotifikasiScreen(),
                ),
              );
            },
          ),
          const SizedBox(width: 8),
        ],
      ),
      body: _tabs[_currentIndex],
      bottomNavigationBar: BottomNavigationBar(
        currentIndex: _currentIndex,
        selectedItemColor: const Color(0xff1E3A5F),
        unselectedItemColor: Colors.grey,
        type: BottomNavigationBarType.fixed,
        onTap: (index) {
          setState(() {
            _currentIndex = index;
          });
        },
        items: const [
          BottomNavigationBarItem(
            icon: Icon(Icons.dashboard_outlined),
            activeIcon: Icon(Icons.dashboard),
            label: 'Beranda',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.menu_book_outlined),
            activeIcon: Icon(Icons.menu_book),
            label: 'Mengajar',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.remove_red_eye_outlined),
            activeIcon: Icon(Icons.remove_red_eye),
            label: 'Mengawas',
          ),
          BottomNavigationBarItem(
            icon: Icon(Icons.person_outline),
            activeIcon: Icon(Icons.person),
            label: 'Profil',
          ),
        ],
      ),
    );
  }
}
